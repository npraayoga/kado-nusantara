#!/bin/bash
AKAR="$(cd "$(dirname "$0")/../.." && pwd)"
B=http://localhost:8001
D=$(mktemp -d); J=$D/c.txt
tok() { curl -s -c $J -b $J "$B$1" | grep -o 'name="_token" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//;s/"//'; }

echo "== T-02 cari nastar + kategori + harga maks (chip)"
curl -s "$B/produk?q=nastar&kategori=kue-dan-camilan&harga_maks=70000" > $D/t2.html
grep -oE '[0-9]+ produk ditemukan' $D/t2.html
grep -oE 'class="chip"[^>]*>[^<]*' $D/t2.html | sed 's/.*>//' | tr -s ' \n' ' '; echo
echo "link hapus chip kategori: $(grep -oE 'href="/produk\?[^"]*"[^>]*class="chip"|class="chip" href="[^"]*"' $D/t2.html | head -3 | tr '\n' ' ')"
echo "kombinasi tanpa hasil: $(curl -s "$B/produk?q=zzzz" | grep -oE 'Produk tidak ditemukan')"

echo "== T-06 checkout tanpa login -> masuk -> kembali ke checkout"
echo "tamu GET /checkout: $(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' $B/checkout)"
T=$(tok "/masuk?lanjut=%2Fcheckout")
# keranjang harus berisi agar checkout tidak dialihkan ke keranjang
T2=$(tok /produk/nastar-keju); curl -s -o /dev/null -c $J -b $J -H "Accept: application/json" -d "_token=$T2&produk_id=1&jumlah=1" $B/keranjang/tambah
T=$(tok "/masuk?lanjut=%2Fcheckout")
echo "setelah login: $(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' -c $J -b $J --data-urlencode "lanjut=/checkout" -d "_token=$T&email=budi@contoh.test&kata_sandi=Demo12345" "$B/masuk?lanjut=%2Fcheckout")"
echo "keranjang tamu tetap ada setelah login: $(curl -s -b $J $B/keranjang | grep -c 'Nastar Keju')"

echo "== T-16 pelanggan baru -> beranda fallback terlaris"
rm -f $J
T=$(tok /daftar)
curl -s -o /dev/null -w "daftar: %{http_code} %{redirect_url}\n" -c $J -b $J --data-urlencode "_token=$T" --data-urlencode "nama=Pelanggan Baru Uji" --data-urlencode "email=baru$RANDOM@uji.test" --data-urlencode "telepon=081234567899" -d "kata_sandi=rahasia123&kata_sandi_ulang=rahasia123" $B/daftar
curl -s -b $J $B/ | grep -oE 'judul-rekomendasi">[^<]+|Halo, [A-Za-z]+' | sed 's/.*">//'
echo "email kembar ditolak: $(T=$(tok /daftar); rm -f $D/c2.txt; T=$(curl -s -c $D/c2.txt -b $D/c2.txt $B/daftar | grep -o 'name="_token" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//;s/"//'); curl -s -o /dev/null -c $D/c2.txt -b $D/c2.txt --data-urlencode "_token=$T" --data-urlencode "nama=Dobel" --data-urlencode "email=sari@contoh.test" --data-urlencode "telepon=081234567899" -d "kata_sandi=rahasia123&kata_sandi_ulang=rahasia123" $B/daftar; curl -s -b $D/c2.txt -c $D/c2.txt $B/daftar | grep -oE 'Email ini sudah terdaftar' | head -1)"

echo "== T-19 injeksi pada pencarian dan formulir"
for q in "%27%20OR%201%3D1%20--" "%22%3B%20DROP%20TABLE%20produk%3B--" "%3Cscript%3Ealert(1)%3C%2Fscript%3E" "%25" "_"; do
  r=$(curl -s -o $D/o.html -w "%{http_code}" "$B/produk?q=$q"); printf "q=%s -> %s, galat SQL: %s, script mentah: %s, jumlah: %s\n" "$q" "$r" "$(grep -ciE 'sqlstate|syntax error|PDOException' $D/o.html)" "$(grep -c '<script>alert' $D/o.html)" "$(grep -oE '[0-9]+ produk ditemukan' $D/o.html)"
done
echo "produk masih ada: $(mysql -u root kado_uji -N -e 'select count(*) from produk')"
rm -f $J; T=$(tok /daftar)
curl -s -o /dev/null -c $J -b $J --data-urlencode "_token=$T" --data-urlencode "nama=<script>alert(1)</script>" --data-urlencode "email=xss@uji.test" --data-urlencode "telepon=081234567899" -d "kata_sandi=rahasia123&kata_sandi_ulang=rahasia123" $B/daftar
echo "nama XSS dilewatkan ke header? mentah=$(curl -s -b $J $B/ | grep -c '<script>alert') escaped=$(curl -s -b $J $B/ | grep -c 'Halo, &lt;script&gt;')"
echo "login form SQLi: $(T=$(tok /masuk); curl -s -o /dev/null -w '%{http_code}' -c $J -b $J --data-urlencode "_token=$T" --data-urlencode "email=' OR '1'='1" --data-urlencode "kata_sandi=x" $B/masuk) ; galat generik: $(curl -s -b $J $B/masuk | grep -oE 'Email atau kata sandi salah' | head -1)"
echo "== T-11 pesanan orang lain (sudah diuji F2: 404)"
echo "== sesi: cookie HttpOnly dan SameSite"
curl -s -i $B/ | grep -i "set-cookie"
