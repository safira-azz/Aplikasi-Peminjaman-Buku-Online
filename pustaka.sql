-- =============================================
-- DATABASE: pustaka
-- Sistem Pustaka Booking - CodeIgniter 3
-- =============================================

CREATE DATABASE IF NOT EXISTS `pustaka` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `pustaka`;

-- =============================================
-- Tabel: role
-- =============================================
CREATE TABLE IF NOT EXISTS `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `role` (`id`, `role`) VALUES
(1, 'administrator'),
(2, 'member');

-- =============================================
-- Tabel: users
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 2,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `tanggal_input` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Admin default: admin@pustaka.com / admin123
-- Member default: member@pustaka.com / member123
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role_id`, `is_active`, `image`, `tanggal_input`) VALUES
(1, 'Administrator', 'admin@pustaka.com', 'admin123', 1, 1, NULL, UNIX_TIMESTAMP()),
(2, 'Budi Santoso', 'member@pustaka.com', 'member123', 2, 1, NULL, UNIX_TIMESTAMP());

-- =============================================
-- Tabel: kategori
-- =============================================
CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Fiksi'),
(2, 'Non-Fiksi'),
(3, 'Sains & Teknologi'),
(4, 'Sejarah'),
(5, 'Pendidikan'),
(6, 'Biografi'),
(7, 'Ekonomi & Bisnis'),
(8, 'Agama');

-- =============================================
-- Tabel: buku
-- =============================================
CREATE TABLE IF NOT EXISTS `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul_buku` varchar(200) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `dipinjam` int(11) NOT NULL DEFAULT 0,
  `dibooking` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT 'book-default-cover.jpg',
  PRIMARY KEY (`id`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `buku` (`id`, `judul_buku`, `id_kategori`, `pengarang`, `penerbit`, `tahun_terbit`, `isbn`, `stok`, `dipinjam`, `dibooking`, `image`) VALUES
(1, 'Laskar Pelangi', 1, 'Andrea Hirata', 'Bentang Pustaka', 2005, '978-979-1227-00-1', 5, 0, 0, 'book-default-cover.jpg'),
(2, 'Bumi Manusia', 1, 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, '978-979-407-313-3', 3, 0, 0, 'book-default-cover.jpg'),
(3, 'Sapiens: Riwayat Singkat Umat Manusia', 4, 'Yuval Noah Harari', 'KPG', 2017, '978-602-424-694-5', 4, 0, 0, 'book-default-cover.jpg'),
(4, 'Atomic Habits', 2, 'James Clear', 'Gramedia', 2019, '978-602-06-3655-3', 6, 0, 0, 'book-default-cover.jpg'),
(5, 'Clean Code', 3, 'Robert C. Martin', 'Prentice Hall', 2008, '978-0-13-235088-4', 3, 0, 0, 'book-default-cover.jpg'),
(6, 'Rich Dad Poor Dad', 7, 'Robert T. Kiyosaki', 'Gramedia', 2000, '978-979-22-0682-5', 5, 0, 0, 'book-default-cover.jpg'),
(7, 'Sejarah Indonesia Modern', 4, 'M.C. Ricklefs', 'Gadjah Mada University Press', 2008, '978-979-420-432-0', 2, 0, 0, 'book-default-cover.jpg'),
(8, 'Pemrograman Web dengan PHP', 3, 'Betha Sidik', 'Informatika', 2014, '978-602-1514-10-5', 4, 0, 0, 'book-default-cover.jpg');

-- =============================================
-- Tabel: booking
-- =============================================
CREATE TABLE IF NOT EXISTS `booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tanggal_booking` int(11) NOT NULL,
  `batas_ambil` int(11) NOT NULL,
  `tanggal_pinjam` int(11) DEFAULT NULL,
  `tanggal_kembali` int(11) DEFAULT NULL,
  `tanggal_selesai` int(11) DEFAULT NULL,
  `status` enum('pending','dipinjam','selesai','batal') NOT NULL DEFAULT 'pending',
  `denda` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `buku_id` (`buku_id`),
  CONSTRAINT `booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `booking_buku` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
