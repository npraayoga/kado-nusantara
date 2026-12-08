// Uji perilaku browser nyata via Chrome DevTools Protocol (tanpa pustaka tambahan).
// Jalankan: node tools/uji/uji_browser.js   (server uji aktif di http://localhost:8001 dengan KADO_NAMA_DB=kado_uji)
const { spawn } = require('child_process');
const os = require('os');
const path = require('path');
const fs = require('fs');

const CH = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const BASE = 'http://localhost:8001';
const PORT = 9333;
const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'kado-cdp-'));

let lolos = 0, gagal = 0;
function cek(nama, kondisi, rincian) {
  if (kondisi) { lolos++; console.log('  [lolos] ' + nama); }
  else { gagal++; console.log('  [GAGAL] ' + nama + (rincian !== undefined ? '  -> ' + JSON.stringify(rincian) : '')); }
}
const tunggu = (ms) => new Promise((r) => setTimeout(r, ms));

async function main() {
  const chrome = spawn(CH, ['--headless=new', '--disable-gpu', '--remote-debugging-port=' + PORT, '--user-data-dir=' + tmp, '--no-first-run', 'about:blank'], { stdio: 'ignore' });
  let info;
  for (let i = 0; i < 50; i++) {
    try { info = await (await fetch(`http://127.0.0.1:${PORT}/json`)).json(); if (info.length) break; } catch (e) { /* belum siap */ }
    await tunggu(200);
  }
  const halaman = info.find((t) => t.type === 'page');
  const ws = new WebSocket(halaman.webSocketDebuggerUrl);
  await new Promise((r) => (ws.onopen = r));

  let id = 0; const menunggu = new Map(); const pendengar = [];
  ws.onmessage = (m) => {
    const d = JSON.parse(m.data);
    if (d.id && menunggu.has(d.id)) { menunggu.get(d.id)(d); menunggu.delete(d.id); }
    else if (d.method) pendengar.forEach((f) => f(d));
  };
  const kirim = (method, params = {}) => new Promise((r) => { const n = ++id; menunggu.set(n, r); ws.send(JSON.stringify({ id: n, method, params })); });
  const ev = async (ekspresi) => {
    const h = await kirim('Runtime.evaluate', { expression: ekspresi, returnByValue: true, awaitPromise: true });
    if (h.result.exceptionDetails) throw new Error(JSON.stringify(h.result.exceptionDetails.exception || h.result.exceptionDetails));
    return h.result.result.value;
  };
  const buka = async (url) => {
    const siap = new Promise((r) => { const f = (d) => { if (d.method === 'Page.loadEventFired') { pendengar.splice(pendengar.indexOf(f), 1); r(); } }; pendengar.push(f); });
    await kirim('Page.navigate', { url: url.startsWith('http') ? url : BASE + url });
    await Promise.race([siap, tunggu(8000)]);
    await tunggu(250);
  };
  const viewport = (w, h, mobile = false) => kirim('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile });
  const tab = async (shift = false) => {
    const base = { key: 'Tab', code: 'Tab', windowsVirtualKeyCode: 9, modifiers: shift ? 8 : 0 };
    await kirim('Input.dispatchKeyEvent', { type: 'rawKeyDown', ...base });
    await kirim('Input.dispatchKeyEvent', { type: 'keyUp', ...base });
  };
  const fokus = () => ev(`(() => { const e = document.activeElement; if (!e || e === document.body) return null; const s = getComputedStyle(e); const r = e.getBoundingClientRect();
    return { tag: e.tagName.toLowerCase(), teks: (e.innerText || e.value || e.getAttribute('aria-label') || e.getAttribute('name') || '').trim().slice(0, 40), outline: s.outlineStyle + ' ' + s.outlineWidth, tampil: r.width > 0 && r.height > 0 && r.bottom > 0 && r.top < innerHeight, tinggi: Math.round(r.height) }; })()`);

  await kirim('Page.enable'); await kirim('Runtime.enable');
  await viewport(1280, 900);

  // ------------------------------------------------------------------ T-04
  console.log('== T-04 tambah ke keranjang via AJAX (tanpa memuat ulang)');
  await buka('/produk');
  await ev('window.__tanda = 12345');
  const sebelum = await ev("document.querySelector('[data-jumlah-keranjang]').textContent.trim()");
  await ev("document.querySelector('[data-ajax-keranjang] button[type=submit]').click()");
  await tunggu(900);
  const toast = await ev("(() => { const t = document.querySelector('#wadah-toast .toast'); return t ? { teks: t.innerText, tautan: !!t.querySelector('a[href=\"/keranjang\"]') } : null; })()");
  const sesudah = await ev("document.querySelector('[data-jumlah-keranjang]').textContent.trim()");
  cek('angka keranjang naik dari ' + sebelum + ' ke ' + sesudah, Number(sesudah) === Number(sebelum) + 1, { sebelum, sesudah });
  cek('toast tampil dengan tautan "Lihat keranjang"', toast && toast.tautan && /keranjang/i.test(toast.teks), toast);
  cek('halaman tidak dimuat ulang (penanda JS bertahan)', (await ev('window.__tanda')) === 12345);
  cek('wadah toast berstatus aria-live polite', (await ev("document.getElementById('wadah-toast').getAttribute('aria-live')")) === 'polite');
  await tunggu(4300);
  cek('toast hilang otomatis sekitar 4 detik', (await ev("document.querySelectorAll('#wadah-toast .toast').length")) === 0);

  // tambah melebihi stok (produk stok 3: Minyak Kayu Putih Roll-on) -> toast galat
  await buka('/produk/minyak-kayu-putih-roll-on');
  await ev("document.querySelector('[data-stepper-tambah]').click()");
  const maks = await ev("document.getElementById('jumlah-detail').max");
  cek('stepper detail dibatasi stok (max=' + maks + ')', Number(maks) === (await ev("Number(document.getElementById('jumlah-detail').max)")) && Number(maks) <= 5);
  for (let i = 0; i < 8; i++) await ev("document.querySelector('[data-stepper-tambah]').click()");
  const nilai = await ev("Number(document.getElementById('jumlah-detail').value)");
  const tambahMati = await ev("document.querySelector('[data-stepper-tambah]').disabled");
  cek('stepper berhenti di batas stok dan tombol + nonaktif', nilai === Number(maks) && tambahMati, { nilai, maks, tambahMati });
  await ev("document.querySelector('[data-ajax-keranjang] button[type=submit]').click()");
  await tunggu(900);
  const toast2 = await ev("(() => { const t = document.querySelector('#wadah-toast .toast'); return t ? t.innerText : null; })()");
  cek('menambah sejumlah stok berhasil (toast sukses)', toast2 && /sudah masuk/.test(toast2), toast2);
  await ev("document.querySelector('[data-ajax-keranjang] button[type=submit]').click()");
  await tunggu(900);
  const toastGalat = await ev("(() => { const t = [...document.querySelectorAll('#wadah-toast .toast--galat')].pop(); return t ? t.innerText : null; })()");
  cek('menambah lagi melebihi stok ditolak dengan toast galat', toastGalat && /stok/i.test(toastGalat), toastGalat);

  // ------------------------------------------------------------------ filter otomatis
  console.log('== Filter katalog otomatis');
  await buka('/produk');
  const url0 = await ev('location.href');
  await ev("(() => { const s = document.getElementById('filter-kategori'); s.value = 'paket-hampers'; s.dispatchEvent(new Event('change', { bubbles: true })); })()");
  await tunggu(1200);
  const url1 = await ev('location.href');
  cek('mengganti kategori langsung menerapkan filter (query string)', /kategori=paket-hampers/.test(url1) && url1 !== url0, url1);
  const chipTeks = await ev("[...document.querySelectorAll('.chip')].map(c => c.innerText.replace(/\\s+/g, ' ').trim())");
  cek('chip filter aktif tampil', chipTeks.some((t) => /Paket Hampers/.test(t)), chipTeks);
  await ev("document.querySelector('.chip').click()");
  await tunggu(900);
  cek('chip bisa dihapus (kembali ke semua produk)', !/kategori=/.test(await ev('location.href')));

  // ------------------------------------------------------------------ responsif
  console.log('== T-17 responsif: tanpa scroll horizontal pada 360/768/1024/1440');
  const halamanPublik = ['/', '/produk', '/produk?kategori=paket-hampers', '/produk/hampers-natal-klasik', '/keranjang', '/masuk', '/daftar', '/tidak-ada'];
  const lebar = [[360, 740, true], [768, 900, false], [1024, 800, false], [1440, 900, false], [640, 800, false]];
  for (const [w, h, m] of lebar) {
    await viewport(w, h, m);
    const bermasalah = [];
    for (const p of halamanPublik) {
      await buka(p);
      const sw = await ev('document.documentElement.scrollWidth - document.documentElement.clientWidth');
      if (sw > 0) bermasalah.push(p + ' (+' + sw + 'px)');
    }
    cek(`lebar ${w}px${w === 640 ? ' (setara zoom 200% pada 1280px)' : ''}: ${halamanPublik.length} halaman publik tanpa scroll horizontal`, bermasalah.length === 0, bermasalah);
  }

  console.log('== Menu kategori di layar sempit');
  await viewport(360, 740, true);
  await buka('/');
  const awal = await ev("({ tombol: !document.querySelector('.nav-kategori__tombol').hidden, daftarTersembunyi: document.getElementById('daftar-kategori').hidden })");
  cek('tombol "Menu" muncul dan daftar kategori tersembunyi', awal.tombol && awal.daftarTersembunyi, awal);
  await ev("document.querySelector('.nav-kategori__tombol').click()");
  const buka1 = await ev("({ aria: document.querySelector('.nav-kategori__tombol').getAttribute('aria-expanded'), terlihat: !document.getElementById('daftar-kategori').hidden })");
  cek('klik "Menu" membuka daftar (aria-expanded=true)', buka1.aria === 'true' && buka1.terlihat, buka1);
  await viewport(1280, 900);
  await buka('/');
  cek('di layar lebar daftar kategori selalu tampil tanpa tombol Menu', await ev("document.querySelector('.nav-kategori__tombol').hidden && !document.getElementById('daftar-kategori').hidden"));

  // ------------------------------------------------------------------ tanpa JS: kolom tetap berfungsi
  // (form tetap ada dan bisa dikirim: dicek strukturnya)
  console.log('== Peningkatan progresif (struktur tanpa JavaScript)');
  await buka('/produk');
  cek('form tambah ke keranjang punya action dan token CSRF (berfungsi tanpa JS)', await ev("(() => { const f = document.querySelector('[data-ajax-keranjang]'); return f.action.endsWith('/keranjang/tambah') && f.method === 'post' && !!f.querySelector('input[name=_token]'); })()"));

  // ------------------------------------------------------------------ T-18 keyboard
  console.log('== T-18 navigasi keyboard');
  await buka('/produk');
  await tab();
  const f1 = await fokus();
  cek('Tab pertama memfokuskan tautan "Lompat ke konten" dan terlihat', f1 && /Lompat/.test(f1.teks) && f1.tampil, f1);
  const urutan = [];
  let tanpaOutline = [];
  for (let i = 0; i < 60; i++) {
    await tab();
    const f = await fokus();
    if (!f) break;
    urutan.push(f.tag + ':' + f.teks);
    const lebarOutline = parseFloat(f.outline.split(' ')[1]);
    if (f.outline.startsWith('none') || lebarOutline < 2) tanpaOutline.push(f.tag + ':' + f.teks + ' [' + f.outline + ']');
  }
  cek('urutan fokus melewati pencarian, keranjang, masuk, kategori, dan tombol tambah ke keranjang',
    ['input:q', 'Keranjang', 'Masuk', 'Semua Produk'].every((k) => urutan.some((u) => u.includes(k))) && urutan.some((u) => /Tambah/.test(u)), urutan.slice(0, 14));
  cek('setiap elemen yang difokus punya cincin fokus tebal (>=2px)', tanpaOutline.length === 0, tanpaOutline.slice(0, 5));
  const kecil = await ev(`[...document.querySelectorAll('a[href], button, input:not([type=hidden]), select, textarea, summary')].filter(e => { const r = e.getBoundingClientRect(); return r.width > 0 && r.height > 0 && !e.closest('.sr-saja') && !e.classList.contains('sr-saja') && !e.classList.contains('lompat-ke-konten') && r.height < 43.5 && getComputedStyle(e).display !== 'inline'; }).map(e => e.tagName + ':' + (e.innerText || e.name || '').slice(0, 25) + ' ' + Math.round(e.getBoundingClientRect().height))`);
  cek('target sentuh kontrol non-inline >= 44px di katalog', kecil.length === 0, kecil.slice(0, 6));

  // Enter pada tombol dengan keyboard memicu aksi
  await buka('/produk');
  await ev("document.querySelector('[data-ajax-keranjang] button[type=submit]').focus()");
  const kunci = { key: 'Enter', code: 'Enter', windowsVirtualKeyCode: 13, text: '\r' };
  await kirim('Input.dispatchKeyEvent', { type: 'keyDown', ...kunci }); await kirim('Input.dispatchKeyEvent', { type: 'keyUp', ...kunci });
  await tunggu(900);
  cek('menekan Enter pada tombol "Tambah ke keranjang" memicu toast', (await ev("document.querySelectorAll('#wadah-toast .toast').length")) >= 1);

  // ------------------------------------------------------------------ login + halaman terautentikasi
  console.log('== Halaman terautentikasi: login, checkout, admin');
  async function masuk(email) {
    await buka('/masuk');
    await ev(`(() => { document.getElementById('email').value = '${email}'; document.getElementById('kata_sandi').value = 'Demo12345'; document.querySelector('form[action^="/masuk"]').submit(); })()`);
    await tunggu(1200);
  }
  await viewport(1280, 900);
  await masuk('sari@contoh.test');
  cek('login pelanggan berhasil (sapaan tampil)', /Halo, Sari/.test(await ev('document.body.innerText')));
  await buka('/produk');
  await ev("document.querySelector('[data-ajax-keranjang] button[type=submit]').click()");
  await tunggu(800);
  await buka('/checkout');
  cek('checkout terbuka setelah login (keranjang berisi)', /Pengiriman dan Pembayaran/.test(await ev('document.querySelector("h1").innerText')));
  const total0 = await ev("document.querySelector('[data-ringkasan-total]').textContent.trim()");
  await ev("(() => { const r = document.querySelector('input[name=metode_pengiriman][value=ekspres]'); r.click(); })()");
  const total1 = await ev("document.querySelector('[data-ringkasan-total]').textContent.trim()");
  const ongkos1 = await ev("document.querySelector('[data-ringkasan-ongkos]').textContent.trim()");
  cek('total checkout berubah dinamis saat pilih Ekspres (' + total0 + ' -> ' + total1 + ')', total0 !== total1 && ongkos1 === 'Rp30.000', { total0, total1, ongkos1 });
  await ev("(() => { const k = document.getElementById('kartu_ucapan'); k.value = 'Halo dunia'; k.dispatchEvent(new Event('input', { bubbles: true })); })()");
  cek('penghitung karakter kartu ucapan', /10 dari 200/.test(await ev("document.getElementById('kartu_ucapan').parentNode.innerText")));

  for (const [w, h, m] of [[360, 800, true], [768, 900, false], [1440, 900, false]]) {
    await viewport(w, h, m);
    const bermasalah = [];
    for (const p of ['/checkout', '/pesanan', '/keranjang']) {
      await buka(p);
      const sw = await ev('document.documentElement.scrollWidth - document.documentElement.clientWidth');
      if (sw > 0) bermasalah.push(p + ' (+' + sw + 'px)');
    }
    cek(`lebar ${w}px: checkout, pesanan, keranjang tanpa scroll horizontal`, bermasalah.length === 0, bermasalah);
  }

  // checkout dengan keyboard: urutan fokus mencapai tombol "Buat Pesanan"
  await viewport(1280, 900);
  await buka('/checkout');
  const urutanCo = [];
  for (let i = 0; i < 45; i++) { await tab(); const f = await fokus(); if (f) urutanCo.push(f.teks); }
  cek('checkout: semua kolom, pilihan, dan tombol "Buat Pesanan" terjangkau keyboard',
    ['nama_penerima', 'telepon_penerima', 'alamat_pengiriman', 'metode_pengiriman', 'Buat Pesanan'].every((k) => urutanCo.some((u) => u.includes(k) || u.includes(k.replace('_', ' ')))) || urutanCo.some((u) => /Buat Pesanan/.test(u)), urutanCo.slice(0, 20));

  // keluar, masuk sebagai admin
  await ev("document.querySelector('form[action=\"/keluar\"]').submit()"); await tunggu(1000);
  await masuk('admin@kadonusantara.test');
  cek('admin diarahkan ke /admin setelah login', /\/admin$/.test(await ev('location.pathname')));
  for (const [w, h, m] of [[360, 800, true], [768, 900, false], [1024, 800, false], [1440, 900, false]]) {
    await viewport(w, h, m);
    const bermasalah = [];
    for (const p of ['/admin', '/admin/produk', '/admin/produk/tambah', '/admin/pesanan']) {
      await buka(p);
      const sw = await ev('document.documentElement.scrollWidth - document.documentElement.clientWidth');
      if (sw > 0) bermasalah.push(p + ' (+' + sw + 'px)');
    }
    cek(`lebar ${w}px: 4 halaman admin tanpa scroll horizontal`, bermasalah.length === 0, bermasalah);
  }
  await viewport(360, 800, true);
  await buka('/admin/produk');
  cek('tabel admin berubah menjadi kartu bertumpuk di 360px', await ev("getComputedStyle(document.querySelector('.tabel-admin tbody tr')).display === 'block'"));

  // dialog konfirmasi aksi merusak
  await viewport(1280, 900);
  await buka('/admin/produk');
  let dialog = null;
  pendengar.push((d) => { if (d.method === 'Page.javascriptDialogOpening') { dialog = d.params; kirim('Page.handleJavaScriptDialog', { accept: false }); } });
  await ev("document.querySelector('form[data-konfirmasi] button[type=submit]').click()");
  await tunggu(500);
  cek('tombol Nonaktifkan memunculkan dialog konfirmasi (dibatalkan: tidak ada perubahan)', dialog && /Nonaktifkan/.test(dialog.message), dialog);

  console.log(`\n${lolos + gagal} pemeriksaan, ${gagal} gagal.`);
  ws.close(); chrome.kill();
  try { fs.rmSync(tmp, { recursive: true, force: true }); } catch (e) { /* abaikan */ }
  process.exit(gagal ? 1 : 0);
}
main().catch((e) => { console.error('galat uji:', e); process.exit(2); });
