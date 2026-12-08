#!/bin/bash
AKAR="$(cd "$(dirname "$0")/../.." && pwd)"
# Uji F4 (admin) pada server uji 8001 + basis data kado_uji.
B=http://localhost:8001
D=$(mktemp -d)
sql() { mysql -u root kado_uji -N -e "$1"; }
tok() { curl -s -c $1 -b $1 "$B$2" | grep -o 'name="_token" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//;s/"//'; }
masuk() { local T; T=$(tok $1 /masuk); curl -s -o /dev/null -c $1 -b $1 -d "_token=$T&email=$2&kata_sandi=Demo12345" $B/masuk; }
kode() { printf "%s" "$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$@")"; }
A=$D/admin.txt; S=$D/sari.txt; G=$D/tamu.txt
masuk $A admin@kadonusantara.test; masuk $S sari@contoh.test

echo "== T-20 akses /admin"
echo "tamu     : $(kode $B/admin)"
echo "pelanggan: $(kode -b $S $B/admin)"
echo "admin    : $(kode -b $A $B/admin)"
echo "pelanggan POST ubah stok: $(T=$(tok $S /); kode -b $S -d "_token=$T&stok=999" $B/admin/produk/1/stok)"
echo "stok produk 1 tetap: $(sql 'select stok from produk where id=1')"

echo "== dashboard"
curl -s -b $A $B/admin | grep -oE 'admin-angka-besar">[^<]+|admin-kartu-status__angka">[0-9]+' | sed 's/.*">/  /' | tr '\n' ' '; echo
echo "total valid di DB: $(sql "select sum(total) from pesanan where status in ('dibayar','diproses','dikirim','selesai')")"
echo "stok menipis di dashboard: $(curl -s -b $A $B/admin | sed -n '/judul-menipis/,$p' | grep -oE 'data-label="Produk">[^<]+' | sed 's/.*">//' | tr '\n' ',')"

echo "== daftar produk admin + filter"
echo "semua   : $(curl -s -b $A "$B/admin/produk" | grep -oE '[0-9]+ produk' | head -1)"
echo "nonaktif: $(curl -s -b $A "$B/admin/produk?status=nonaktif" | grep -oE '[0-9]+ produk' | head -1)"
echo "cari 'nastar': $(curl -s -b $A "$B/admin/produk?q=nastar" | grep -oE '[0-9]+ produk' | head -1)"

echo "== siapkan gambar uji"
php -r '
$im = imagecreatetruecolor(600, 450); $c = imagecolorallocate($im, 184, 65, 106); imagefill($im, 0, 0, $c);
imagepng($im, $argv[1] . "/ok.png"); imagejpeg($im, $argv[1] . "/ok.jpg");
file_put_contents($argv[1] . "/palsu.png", "<?php echo \"dieksekusi\"; ?>");
imagepng($im, $argv[1] . "/gambar.php");
file_put_contents($argv[1] . "/teks.png", "GIF89a<?php system(\$_GET[0]); ?>");
' $D
head -c 3000000 /dev/urandom > $D/besar.png

tambah() { # berkas nama
  local T; T=$(tok $A /admin/produk/tambah)
  curl -s -o /dev/null -w "%{http_code} %{redirect_url}" -c $A -b $A -F "_token=$T" -F "nama=$2" -F "kategori_id=1" -F "harga=${3:-45000}" -F "stok=${4:-10}" -F "deskripsi=Kue uji coba dari skrip pengujian otomatis." ${1:+-F "gambar=@$1"} $B/admin/produk/tambah
}
echo "== T-12 tambah produk dengan gambar"
echo "valid png : $(tambah $D/ok.png 'Kue Uji Satu')"
curl -s -b $A -c $A $B/admin/produk | grep -oE 'Produk Kue Uji Satu berhasil ditambahkan|Kue Uji Satu berhasil ditambahkan' | head -1
GAMBAR=$(sql "select gambar from produk where slug='kue-uji-satu'")
echo "gambar tersimpan: $GAMBAR ; berkas ada: $(test -f $AKAR/public/$GAMBAR && echo YA || echo TIDAK)"
echo "muncul di katalog: $(curl -s "$B/produk?q=uji" | grep -c 'Kue Uji Satu')"
echo "gambar bisa diakses: $(curl -s -o /dev/null -w '%{http_code} %{content_type}' $B/public/$GAMBAR)"
echo "slug kembar -> kue-uji-satu-2: $(tambah $D/ok.jpg 'Kue Uji Satu' >/dev/null; sql "select count(*) from produk where slug='kue-uji-satu-2'")"

echo "== validasi unggahan (semua harus ditolak, tidak ada produk baru)"
JUMLAH=$(sql "select count(*) from produk")
for f in palsu.png gambar.php teks.png besar.png; do
  r=$(tambah $D/$f "Produk Jahat $f")
  curl -s -b $A -c $A $B/admin/produk/tambah | grep -oE 'bidang__galat" id="gambar-galat">[^<]+' | sed 's/.*">/  /' | head -1
  echo "  $f -> $r"
done
echo "jumlah produk tetap: $JUMLAH -> $(sql "select count(*) from produk")"
echo "berkas di uploads (hanya ok.png/ok.jpg hasil acak): $(ls $AKAR/public/uploads/produk | grep -v gitkeep | wc -l)"
echo "validasi isian: $(tambah '' '' 0 -5)"
curl -s -b $A -c $A $B/admin/produk/tambah | grep -oE 'bidang__galat" id="[a-z_]+-galat">[^<]+' | sed 's/.*id="/  /;s/-galat">/: /'

echo "== ubah produk + ganti gambar (gambar lama terhapus)"
ID=$(sql "select id from produk where slug='kue-uji-satu'")
T=$(tok $A /admin/produk/$ID/ubah)
curl -s -o /dev/null -w "%{http_code} " -c $A -b $A -F "_token=$T" -F "nama=Kue Uji Satu Revisi" -F "kategori_id=1" -F "harga=50000" -F "stok=8" -F "deskripsi=Deskripsi revisi untuk produk uji." -F "gambar=@$D/ok.jpg" $B/admin/produk/$ID/ubah; echo
echo "nama/harga: $(sql "select nama,harga,slug from produk where id=$ID")"
echo "gambar lama dihapus: $(test -f $AKAR/public/$GAMBAR && echo TIDAK || echo YA)"
GAMBAR2=$(sql "select gambar from produk where id=$ID"); echo "gambar baru: $GAMBAR2"

echo "== T-13 stok jadi 3 -> Menipis"
T=$(tok $A /admin/produk)
curl -s -o /dev/null -c $A -b $A -d "_token=$T&stok=3&kembali=/admin/produk" $B/admin/produk/$ID/stok
curl -s -b $A "$B/admin/produk?q=Revisi" | grep -oE 'lencana--peringatan">Menipis' | head -1
curl -s "$B/produk/kue-uji-satu" | grep -oE 'Stok menipis' | head -1
curl -s "$B/produk?q=revisi" | grep -oE 'lencana lencana--peringatan">Stok menipis' | head -1
echo "stok negatif ditolak: $(curl -s -o /dev/null -c $A -b $A -d "_token=$T&stok=-4&kembali=/admin/produk" $B/admin/produk/$ID/stok; sql "select stok from produk where id=$ID")"

echo "== nonaktifkan -> hilang dari katalog dan detail 404, tetap ada di riwayat"
curl -s -o /dev/null -c $A -b $A -d "_token=$T&aktif=0&kembali=/admin/produk" $B/admin/produk/$ID/status
echo "katalog: $(curl -s "$B/produk?q=revisi" | grep -c 'Kue Uji Satu Revisi') ; detail: $(curl -s -o /dev/null -w '%{http_code}' $B/produk/kue-uji-satu)"
curl -s -o /dev/null -c $A -b $A -d "_token=$T&aktif=1&kembali=/admin/produk" $B/admin/produk/$ID/status
echo "diaktifkan lagi, detail: $(curl -s -o /dev/null -w '%{http_code}' $B/produk/kue-uji-satu)"

echo "== T-14 siklus pesanan"
# pelanggan membuat pesanan baru (produk uji, 2 buah)
T=$(tok $S /produk/kue-uji-satu)
curl -s -o /dev/null -c $S -b $S -H "Accept: application/json" -d "_token=$T&produk_id=$ID&jumlah=2" $B/keranjang/tambah
T=$(tok $S /checkout)
R=$(curl -s -o /dev/null -w "%{redirect_url}" -c $S -b $S --data-urlencode "_token=$T" --data-urlencode "nama_penerima=Sari" --data-urlencode "telepon_penerima=081200000002" --data-urlencode "alamat_pengiriman=Jl. Uji Coba No. 5, Surabaya" -d "metode_pengiriman=reguler&metode_pembayaran=transfer_bank" $B/checkout)
K=$(basename $R); echo "pesanan: $K ; stok produk uji: $(sql "select stok from produk where id=$ID") (3-2=1)"
ubah() { local T2; T2=$(tok $A /admin/pesanan/$K); curl -s -o /dev/null -c $A -b $A -d "_token=$T2&status=$1&nomor_resi=$2" $B/admin/pesanan/$K/status; curl -s -b $A -c $A $B/admin/pesanan/$K | grep -oE 'pesan--(sukses|galat)[^>]*>[^<]*<strong>[^<]*</strong>[^<]*' | head -1 | sed 's/<[^>]*>//g' ; echo "    status DB: $(sql "select status from pesanan where kode_pesanan='$K'")"; }
echo "- lompat menunggu -> selesai (harus ditolak):"; ubah selesai
echo "- lompat menunggu -> dikirim (harus ditolak):"; ubah dikirim
echo "- menunggu -> dibayar:"; ubah dibayar
echo "  pembayaran ikut berhasil: $(sql "select p.status from pembayaran p join pesanan o on o.id=p.pesanan_id where o.kode_pesanan='$K'")"
echo "- dibayar -> diproses:"; ubah diproses
echo "- diproses -> dikirim (resi):"; ubah dikirim "JNE12345678"
echo "  resi: $(sql "select nomor_resi from pesanan where kode_pesanan='$K'")"
echo "- batal saat dikirim (harus ditolak):"; ubah dibatalkan
echo "- dikirim -> selesai:"; ubah selesai
echo "- selesai -> diproses (final, harus ditolak):"; ubah diproses

echo "== batal oleh admin saat diproses mengembalikan stok"
T=$(tok $S /produk/kue-uji-satu); curl -s -o /dev/null -c $S -b $S -H "Accept: application/json" -d "_token=$T&produk_id=$ID&jumlah=1" $B/keranjang/tambah
T=$(tok $S /checkout)
R=$(curl -s -o /dev/null -w "%{redirect_url}" -c $S -b $S --data-urlencode "_token=$T" --data-urlencode "nama_penerima=Sari" --data-urlencode "telepon_penerima=081200000002" --data-urlencode "alamat_pengiriman=Jl. Uji Coba No. 5, Surabaya" -d "metode_pengiriman=ekspres&metode_pembayaran=dompet_digital" $B/checkout)
K=$(basename $R); S1=$(sql "select stok from produk where id=$ID")
ubah dibayar >/dev/null; ubah diproses >/dev/null; echo "stok sebelum batal: $S1"; ubah dibatalkan
echo "stok sesudah batal: $(sql "select stok from produk where id=$ID") (harus $((S1+1)))"

echo "== filter dan pencarian pesanan admin"
echo "status selesai: $(curl -s -b $A "$B/admin/pesanan?status=selesai" | grep -oE '[0-9]+ pesanan' | head -1) ; cari kode: $(curl -s -b $A "$B/admin/pesanan?q=$K" | grep -oE '[0-9]+ pesanan' | head -1)"
echo "XSS di pencarian: $(curl -s -b $A "$B/admin/pesanan?q=%3Cscript%3E" | grep -c '<script>alert')"
echo "pelanggan lihat /admin/pesanan/$K: $(kode -b $S $B/admin/pesanan/$K)"
echo "KODE=$K ID=$ID"
