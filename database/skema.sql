-- Skema Kado Nusantara (MySQL/MariaDB, InnoDB, utf8mb4).
-- Basis data dibuat dulu lewat panel/phpMyAdmin, lalu berkas ini diimpor ke dalamnya.
-- Semua FK memakai ON DELETE RESTRICT: tidak ada hard delete data transaksional.

SET NAMES utf8mb4;

CREATE TABLE pengguna (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    peran ENUM('pelanggan', 'admin') NOT NULL DEFAULT 'pelanggan',
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(60) NOT NULL,
    slug VARCHAR(80) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_nama (nama),
    UNIQUE KEY uq_kategori_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE produk (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kategori_id INT UNSIGNED NOT NULL,
    nama VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    gambar VARCHAR(255) NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_produk_slug (slug),
    KEY idx_produk_kategori (kategori_id),
    KEY idx_produk_aktif_dibuat (aktif, dibuat_pada),
    CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pesanan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_pesanan VARCHAR(20) NOT NULL,
    pengguna_id INT UNSIGNED NOT NULL,
    status ENUM('menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan')
        NOT NULL DEFAULT 'menunggu_pembayaran',
    nama_penerima VARCHAR(100) NOT NULL,
    telepon_penerima VARCHAR(20) NOT NULL,
    alamat_pengiriman TEXT NOT NULL,
    metode_pengiriman ENUM('reguler', 'ekspres') NOT NULL,
    ongkos_kirim INT UNSIGNED NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    total INT UNSIGNED NOT NULL,
    kartu_ucapan VARCHAR(200) NULL,
    nomor_resi VARCHAR(40) NULL,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pesanan_kode (kode_pesanan),
    KEY idx_pesanan_status (status),
    KEY idx_pesanan_pengguna (pengguna_id),
    CONSTRAINT fk_pesanan_pengguna FOREIGN KEY (pengguna_id) REFERENCES pengguna (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE item_pesanan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_id INT UNSIGNED NOT NULL,
    produk_id INT UNSIGNED NOT NULL,
    nama_produk VARCHAR(120) NOT NULL,
    harga_satuan INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_item_pesanan_produk (pesanan_id, produk_id),
    KEY idx_item_pesanan_produk (produk_id),
    CONSTRAINT fk_item_pesanan_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan (id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_pesanan_produk FOREIGN KEY (produk_id) REFERENCES produk (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pembayaran (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_id INT UNSIGNED NOT NULL,
    metode ENUM('transfer_bank', 'dompet_digital') NOT NULL,
    status ENUM('menunggu', 'berhasil') NOT NULL DEFAULT 'menunggu',
    kode_referensi VARCHAR(30) NOT NULL,
    dibayar_pada DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pembayaran_pesanan (pesanan_id),
    CONSTRAINT fk_pembayaran_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
