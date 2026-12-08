#!/bin/bash
AKAR="$(cd "$(dirname "$0")/../.." && pwd)"
# Uji alur F2 lewat curl. Menjalankan: bash uji_f2.sh
B=http://localhost:8001
D=$(mktemp -d)
CJ=$D/cj.txt
tok() { curl -s -c $CJ -b $CJ "$B$1" | grep -o 'name="_token" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//;s/"//'; }
post() { # path data...
  local p=$1; shift
  curl -s -o $D/out.html -w "%{http_code} %{redirect_url}" -c $CJ -b $CJ "$@" "$B$p"
}
stok() { mysql -u root kado_uji -N -e "select stok from produk where slug='$1'"; }

echo "== login sari"
T=$(tok /masuk); post /masuk -d "_token=$T&email=sari@contoh.test&kata_sandi=Demo12345"; echo
echo "stok nastar-keju awal: $(stok nastar-keju); lapis-legit-mini: $(stok lapis-legit-mini)"

echo "== tambah (JSON)"
T=$(tok /produk/nastar-keju)
curl -s -c $CJ -b $CJ -H "Accept: application/json" -d "_token=$T&produk_id=1&jumlah=2" $B/keranjang/tambah; echo
echo "== tambah melebihi stok (lapis legit stok 4, minta 9)"
curl -s -c $CJ -b $CJ -H "Accept: application/json" -d "_token=$T&produk_id=5&jumlah=9" $B/keranjang/tambah; echo
echo "== tambah produk habis (rempeyek id 8)"
curl -s -c $CJ -b $CJ -H "Accept: application/json" -d "_token=$T&produk_id=8&jumlah=1" $B/keranjang/tambah; echo
echo "== tambah tanpa JS (redirect)"
post /keranjang/tambah -d "_token=$T&produk_id=9&jumlah=1&kembali=/produk"; echo
echo "== ubah jumlah nastar jadi 3, lalu 999 (ditolak)"
post /keranjang/ubah -d "_token=$T&produk_id=1&jumlah=3"; echo
curl -s -c $CJ -b $CJ -H "Accept: application/json" -d "_token=$T&produk_id=1&jumlah=999" $B/keranjang/ubah; echo
echo "== halaman keranjang"
curl -s -c $CJ -b $CJ $B/keranjang | grep -oE "Subtotal </span>Rp[0-9.]+|Nastar Keju</a>|Teh Melati Kemasan</a>" | sort | uniq -c
echo "angka keranjang di header: $(curl -s -c $CJ -b $CJ $B/ | grep -o 'data-jumlah-keranjang>[0-9]*' )"

echo "== checkout validasi kosong"
T=$(tok /checkout)
post /checkout -d "_token=$T&nama_penerima=&telepon_penerima=1&alamat_pengiriman=x"; echo
curl -s -c $CJ -b $CJ $B/checkout | grep -oE 'bidang__galat[^<]*<' | head -5

echo "== checkout lengkap"
T=$(tok /checkout)
HASIL=$(post /checkout --data-urlencode "_token=$T" --data-urlencode "nama_penerima=Sari Wulandari" --data-urlencode "telepon_penerima=081200000002" --data-urlencode "alamat_pengiriman=Jl. Mawar No. 12, Rungkut, Surabaya" -d "metode_pengiriman=ekspres&metode_pembayaran=transfer_bank" --data-urlencode "kartu_ucapan=Selamat Natal <b>x</b>")
echo "$HASIL"
URLBAYAR=$(echo "$HASIL" | awk '{print $2}')
KODE=$(basename "$URLBAYAR")
echo "kode: $KODE"
echo "stok nastar-keju sesudah checkout (harus awal-3): $(stok nastar-keju)"
mysql -u root kado_uji -e "select kode_pesanan,status,subtotal,ongkos_kirim,total,kartu_ucapan from pesanan where kode_pesanan='$KODE'; select status,kode_referensi from pembayaran p join pesanan o on o.id=p.pesanan_id where o.kode_pesanan='$KODE'"
echo "keranjang setelah checkout: $(curl -s -c $CJ -b $CJ $B/ | grep -o 'data-jumlah-keranjang>[0-9]*')"
curl -s -c $CJ -b $CJ "$URLBAYAR" | grep -oE "Mode simulasi|Simulasikan Pembayaran|8808[0-9]+"

echo "== bayar dua kali"
T=$(tok "/pembayaran/$KODE")
post "/pembayaran/$KODE/simulasi" -d "_token=$T"; echo
mysql -u root kado_uji -N -e "select dibayar_pada from pembayaran p join pesanan o on o.id=p.pesanan_id where o.kode_pesanan='$KODE'" > $D/t1
sleep 2
post "/pembayaran/$KODE/simulasi" -d "_token=$T"; echo
mysql -u root kado_uji -N -e "select dibayar_pada from pembayaran p join pesanan o on o.id=p.pesanan_id where o.kode_pesanan='$KODE'" > $D/t2
echo "waktu bayar sama setelah klik ulang: $(cmp -s $D/t1 $D/t2 && echo YA || echo TIDAK)"
mysql -u root kado_uji -N -e "select status from pesanan where kode_pesanan='$KODE'"

echo "== batal pesanan yang sudah dibayar (harus ditolak)"
T=$(tok "/pesanan/$KODE")
post "/pesanan/$KODE/batal" -d "_token=$T"; echo
mysql -u root kado_uji -N -e "select status from pesanan where kode_pesanan='$KODE'"

echo "== pesanan kedua lalu batal (stok kembali)"
T=$(tok /produk/nastar-keju)
curl -s -c $CJ -b $CJ -H "Accept: application/json" -d "_token=$T&produk_id=1&jumlah=2" $B/keranjang/tambah > /dev/null
S1=$(stok nastar-keju)
T=$(tok /checkout)
HASIL=$(post /checkout --data-urlencode "_token=$T" --data-urlencode "nama_penerima=Sari" --data-urlencode "telepon_penerima=081200000002" --data-urlencode "alamat_pengiriman=Jl. Mawar No. 12, Rungkut, Surabaya" -d "metode_pengiriman=reguler&metode_pembayaran=dompet_digital")
KODE2=$(basename "$(echo "$HASIL" | awk '{print $2}')")
echo "stok sebelum batal: $(stok nastar-keju) (awal sebelum pesanan 2: $S1)"
T=$(tok "/pesanan/$KODE2")
post "/pesanan/$KODE2/batal" -d "_token=$T"; echo
echo "stok sesudah batal: $(stok nastar-keju) | status: $(mysql -u root kado_uji -N -e "select status from pesanan where kode_pesanan='$KODE2'")"

echo "== pesanan sari: bayar pesanan yang sudah dibatalkan"
T=$(tok "/pembayaran/$KODE2")
post "/pembayaran/$KODE2/simulasi" -d "_token=$T"; echo

echo "== pelanggan lain (budi) membuka pesanan sari"
rm -f $CJ
T=$(tok /masuk); post /masuk -d "_token=$T&email=budi@contoh.test&kata_sandi=Demo12345" > /dev/null
for u in /pesanan/$KODE /pembayaran/$KODE /pesanan/KN-00000000-XXXX; do printf "$u -> "; curl -s -o /dev/null -w "%{http_code}\n" -b $CJ $B$u; done
T=$(tok /pesanan)
post "/pesanan/$KODE/batal" -d "_token=$T"; echo

echo "== tamu membuka pesanan"
printf "tamu /pesanan/$KODE -> "; curl -s -o /dev/null -w "%{http_code}\n" $B/pesanan/$KODE

echo "== checkout dengan keranjang kosong"
rm -f $CJ
T=$(tok /masuk); post /masuk -d "_token=$T&email=budi@contoh.test&kata_sandi=Demo12345" > /dev/null
printf "GET /checkout (keranjang kosong) -> "; curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" -b $CJ $B/checkout

echo "== XSS kartu ucapan tampil sebagai teks"
rm -f $CJ
T=$(tok /masuk); post /masuk -d "_token=$T&email=sari@contoh.test&kata_sandi=Demo12345" > /dev/null
curl -s -b $CJ "$B/pesanan/$KODE" | grep -c "<b>x</b>"
curl -s -b $CJ "$B/pesanan/$KODE" | grep -o "Selamat Natal &lt;b&gt;x&lt;/b&gt;"
echo "KODE=$KODE KODE2=$KODE2"
