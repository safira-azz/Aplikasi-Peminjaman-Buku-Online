<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$sqls = [
"CREATE DATABASE IF NOT EXISTS `pustaka` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci",
"USE `pustaka`",
"CREATE TABLE IF NOT EXISTS `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8",
"INSERT IGNORE INTO `role` (`id`, `role`) VALUES (1,'administrator'),(2,'member')",
"CREATE TABLE IF NOT EXISTS `users` (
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
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8",
"INSERT IGNORE INTO `users` (`id`,`nama`,`email`,`password`,`role_id`,`is_active`,`image`,`tanggal_input`) VALUES
 (1,'Administrator','admin@pustaka.com','admin123',1,1,NULL,UNIX_TIMESTAMP()),
 (2,'Budi Santoso','member@pustaka.com','member123',2,1,NULL,UNIX_TIMESTAMP())",
"CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8",
"INSERT IGNORE INTO `kategori` (`id_kategori`,`nama_kategori`) VALUES
 (1,'Fiksi'),(2,'Non-Fiksi'),(3,'Sains & Teknologi'),
 (4,'Sejarah'),(5,'Pendidikan'),(6,'Biografi'),
 (7,'Ekonomi & Bisnis'),(8,'Agama')",
"CREATE TABLE IF NOT EXISTS `buku` (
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
  KEY `id_kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8",
"INSERT IGNORE INTO `buku` (`id`,`judul_buku`,`id_kategori`,`pengarang`,`penerbit`,`tahun_terbit`,`isbn`,`stok`,`dipinjam`,`dibooking`,`image`) VALUES
 (1,'Laskar Pelangi',1,'Andrea Hirata','Bentang Pustaka',2005,'978-979-1227-00-1',5,0,0,'book-default-cover.jpg'),
 (2,'Bumi Manusia',1,'Pramoedya Ananta Toer','Hasta Mitra',1980,'978-979-407-313-3',3,0,0,'book-default-cover.jpg'),
 (3,'Sapiens: Riwayat Singkat Umat Manusia',4,'Yuval Noah Harari','KPG',2017,'978-602-424-694-5',4,0,0,'book-default-cover.jpg'),
 (4,'Atomic Habits',2,'James Clear','Gramedia',2019,'978-602-06-3655-3',6,0,0,'book-default-cover.jpg'),
 (5,'Clean Code',3,'Robert C. Martin','Prentice Hall',2008,'978-0-13-235088-4',3,0,0,'book-default-cover.jpg'),
 (6,'Rich Dad Poor Dad',7,'Robert T. Kiyosaki','Gramedia',2000,'978-979-22-0682-5',5,0,0,'book-default-cover.jpg'),
 (7,'Sejarah Indonesia Modern',4,'M.C. Ricklefs','Gadjah Mada University Press',2008,'978-979-420-432-0',2,0,0,'book-default-cover.jpg'),
 (8,'Pemrograman Web dengan PHP',3,'Betha Sidik','Informatika',2014,'978-602-1514-10-5',4,0,0,'book-default-cover.jpg')",
"CREATE TABLE IF NOT EXISTS `booking` (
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
  KEY `buku_id` (`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8",
];

$conn->select_db('pustaka') ?: null;
$errors = [];
foreach ($sqls as $sql) {
    if (!$conn->query($sql)) {
        $errors[] = $conn->error . " | SQL: " . substr($sql, 0, 80);
    }
}

$conn->close();

if (empty($errors)) {
    echo '<div style="font-family:sans-serif;max-width:500px;margin:60px auto;padding:30px;background:#d1f2e0;border-radius:12px;border-left:5px solid #27ae60">
        <h2 style="color:#1a7a40">✅ Instalasi Berhasil!</h2>
        <p>Database <strong>pustaka</strong> berhasil dibuat.</p>
        <hr style="border:none;border-top:1px solid #a8dfc0;margin:16px 0">
        <p><strong>Akun Login:</strong></p>
        <table style="width:100%;font-size:14px">
            <tr><td>Admin</td><td>admin@pustaka.com</td><td><strong>admin123</strong></td></tr>
            <tr><td>Member</td><td>member@pustaka.com</td><td><strong>member123</strong></td></tr>
        </table>
        <hr style="border:none;border-top:1px solid #a8dfc0;margin:16px 0">
        <a href="index.php" style="display:inline-block;padding:10px 22px;background:#27ae60;color:#fff;border-radius:8px;text-decoration:none;font-weight:700">🚀 Buka Aplikasi</a>
        <p style="margin-top:14px;font-size:12px;color:#555">Hapus file <strong>install.php</strong> setelah instalasi selesai.</p>
    </div>';
} else {
    echo '<div style="font-family:sans-serif;max-width:600px;margin:60px auto;padding:30px;background:#fdecea;border-radius:12px;border-left:5px solid #e74c3c">
        <h2 style="color:#a02020">❌ Ada Error</h2>';
    foreach ($errors as $e) echo '<p style="font-size:13px;color:#a02020">' . htmlspecialchars($e) . '</p>';
    echo '</div>';
}
?>
