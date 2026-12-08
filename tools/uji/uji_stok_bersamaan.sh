#!/bin/bash
AKAR="$(cd "$(dirname "$0")/../.." && pwd)"
# T-10: dua sesi berebut stok terakhir (Lapis Legit Mini, stok 4; masing-masing meminta 3).
B=http://localhost:8001
D=$(mktemp -d)
sql() { mysql -u root kado_uji -N -e "$1"; }
tok() { curl -s -c $1 -b $1 "$B$2" | grep -o 'name="_token" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//;s/"//'; }

masuk() { # jar email
  local T; T=$(tok $1 /masuk)
  curl -s -o /dev/null -c $1 -b $1 -d "_token=$T&email=$2&kata_sandi=Demo12345" $B/masuk
  T=$(tok $1 /produk/lapis-legit-mini)
  curl -s -o /dev/null -c $1 -b $1 -H "Accept: application/json" -d "_token=$T&produk_id=5&jumlah=3" $B/keranjang/tambah
}
masuk $D/a.txt sari@contoh.test
masuk $D/b.txt budi@contoh.test
echo "stok awal: $(sql "select stok from produk where id=5")"
TA=$(tok $D/a.txt /checkout); TB=$(tok $D/b.txt /checkout)

kirim() {
  curl -s -o /dev/null -w "$1 -> %{http_code} %{redirect_url}\n" -c $2 -b $2 \
    --data-urlencode "_token=$3" --data-urlencode "nama_penerima=Uji $1" --data-urlencode "telepon_penerima=081200000002" \
    --data-urlencode "alamat_pengiriman=Jl. Uji Coba No. 1, Surabaya" -d "metode_pengiriman=reguler&metode_pembayaran=transfer_bank" $B/checkout
}
kirim A $D/a.txt $TA &
kirim B $D/b.txt $TB &
wait
echo "stok akhir (harus 1, tidak negatif): $(sql "select stok from produk where id=5")"
echo "pesanan baru berisi produk 5 (harus 1): $(sql "select count(*) from item_pesanan i join pesanan o on o.id=i.pesanan_id where i.produk_id=5 and o.dibuat_pada > now() - interval 1 minute")"
echo "pesan galat pada sesi yang kalah:"
for j in a b; do curl -s -b $D/$j.txt -c $D/$j.txt $B/keranjang | grep -oE "Stok tidak mencukupi[^<]*" | head -1; done
