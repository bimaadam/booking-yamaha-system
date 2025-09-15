-- Membuat Database
CREATE DATABASE IF NOT EXISTS `yamaha_service_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `yamaha_service_db`;

-- Struktur tabel untuk `admin`
CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data untuk tabel `admin` (password: admin)
INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`, `email`, `tanggal_dibuat`) VALUES
(1, 'Administrator', 'admin', '$2y$10$gL.oA.i2k/s5s9a8s7d6f5g4h3j2k1l0.QWERTYUIOPASDFGH', 'admin@yamaha.com', '2025-09-09 14:49:17');

-- Struktur tabel untuk `booking_servis`
CREATE TABLE `booking_servis` (
  `id_booking` int(11) NOT NULL,
  `id_customer` int(11) DEFAULT NULL,
  `id_motor` int(11) DEFAULT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `id_teknisi` int(11) DEFAULT NULL,
  `tanggal_booking` date DEFAULT NULL,
  `jam_booking` time DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Struktur tabel untuk `customer`
CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL,
  `nama_customer` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Struktur tabel untuk `layanan_servis`
CREATE TABLE `layanan_servis` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data untuk tabel `layanan_servis`
INSERT INTO `layanan_servis` (`id_layanan`, `nama_layanan`, `deskripsi`, `harga`, `tanggal_dibuat`) VALUES
(1, 'Servis Ringan', 'Pemeriksaan umum dan ganti oli', '150000.00', '2025-09-09 14:49:17'),
(2, 'Servis Lengkap', 'Tune-up dan cek komponen utama', '350000.00', '2025-09-09 14:49:17'),
(3, 'Ganti Oli', 'Penggantian oli mesin Yamaha', '75000.00', '2025-09-09 14:49:17'),
(4, 'Cek Rem', 'Pemeriksaan sistem rem', '100000.00', '2025-09-09 14:49:17');

-- Struktur tabel untuk `motor`
CREATE TABLE `motor` (
  `id_motor` int(11) NOT NULL,
  `id_customer` int(11) DEFAULT NULL,
  `merk` varchar(50) DEFAULT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `plat_nomor` varchar(20) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Struktur tabel untuk `teknisi`
CREATE TABLE `teknisi` (
  `id_teknisi` int(11) NOT NULL,
  `nama_teknisi` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data untuk tabel `teknisi` (password: 12345)
INSERT INTO `teknisi` (`id_teknisi`, `nama_teknisi`, `username`, `password`, `created_at`) VALUES
(1, 'Budi Setiawan', 'teknisi1', '$2y$10$G5g4h3j2k1l0.QWERTYUIOPASDFGH.i2k/s5s9a8s7d6f', '2025-09-09 19:02:42'),
(2, 'Andi Firmansyah', 'teknisi2', '$2y$10$G5g4h3j2k1l0.QWERTYUIOPASDFGH.i2k/s5s9a8s7d6f', '2025-09-09 19:02:42');

-- Indexes for dumped tables
ALTER TABLE `admin` ADD PRIMARY KEY (`id_admin`);
ALTER TABLE `booking_servis` ADD PRIMARY KEY (`id_booking`), ADD KEY `id_customer` (`id_customer`), ADD KEY `id_motor` (`id_motor`), ADD KEY `id_layanan` (`id_layanan`), ADD KEY `id_teknisi` (`id_teknisi`);
ALTER TABLE `customer` ADD PRIMARY KEY (`id_customer`);
ALTER TABLE `layanan_servis` ADD PRIMARY KEY (`id_layanan`);
ALTER TABLE `motor` ADD PRIMARY KEY (`id_motor`), ADD KEY `id_customer` (`id_customer`);
ALTER TABLE `teknisi` ADD PRIMARY KEY (`id_teknisi`);

-- AUTO_INCREMENT for dumped tables
ALTER TABLE `admin` MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `booking_servis` MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `customer` MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `layanan_servis` MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
ALTER TABLE `motor` MODIFY `id_motor` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `teknisi` MODIFY `id_teknisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- Constraints for dumped tables
ALTER TABLE `booking_servis`
  ADD CONSTRAINT `booking_servis_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`),
  ADD CONSTRAINT `booking_servis_ibfk_2` FOREIGN KEY (`id_motor`) REFERENCES `motor` (`id_motor`),
  ADD CONSTRAINT `booking_servis_ibfk_3` FOREIGN KEY (`id_layanan`) REFERENCES `layanan_servis` (`id_layanan`),
  ADD CONSTRAINT `booking_servis_ibfk_4` FOREIGN KEY (`id_teknisi`) REFERENCES `teknisi` (`id_teknisi`);

ALTER TABLE `motor`
  ADD CONSTRAINT `motor_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`);
