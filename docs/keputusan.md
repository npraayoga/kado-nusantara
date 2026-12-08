# Catatan Keputusan

## 2026-12-09 — Penamaan folder
Folder tingkat atas dan folder aset memakai nama Inggris sesuai praktik web umum, agar lebih lazim bagi pembaca luar. Pemetaan dari PRD Bagian 12:

| PRD | Dipakai |
|---|---|
| `sumber/` | `src/` |
| `konfigurasi/` | `config/` |
| `basis_data/` | `database/` |
| `alat/` | `tools/` |
| `dokumentasi/` | `docs/` |
| `publik/` | `public/` |
| `publik/aset/{css,js,font,gambar}` | `public/assets/{css,js,fonts,images}` |
| `publik/unggahan/produk/` | `public/uploads/produk/` |

Folder namespace di dalam `src/` (`Domain/Entitas`, `Aplikasi/KasusPenggunaan`, dst.) tetap Indonesia karena harus sama dengan namespace kelas. Nama berkas, kelas, tabel, kolom, dan rute URL tetap Indonesia. Berkas PRD dipindah ke `docs/`.

## 2026-12-09 — Tambahan kecil di F0
- `src/Presentasi/Http/` (PermintaanHttp, ResponsHttp) ditambahkan agar pengendali tidak menyentuh superglobal. Folder ini tidak ada di PRD.
- Akar web = akar proyek (seperti `htdocs` InfinityFree), jadi URL aset berbentuk `/public/assets/...`.
- Templat tampilan dikecualikan dari kewajiban `declare(strict_types=1)` di cek arsitektur.
- Font DM Sans dan Fraunces (subset latin) di-host sendiri di `public/assets/fonts/`.
