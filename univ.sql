-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 03:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `univ`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `email`, `password`, `username`) VALUES
(1, 'admin1@gmail.com', '123', 'admin1');

-- --------------------------------------------------------

--
-- Table structure for table `bantuan`
--

CREATE TABLE `bantuan` (
  `id_bantuan` int(11) NOT NULL,
  `id_mhs` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `jenis_bantuan` varchar(255) NOT NULL,
  `respon_admin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bantuan`
--

INSERT INTO `bantuan` (`id_bantuan`, `id_mhs`, `pesan`, `jenis_bantuan`, `respon_admin`) VALUES
(4, 1, 'Test', 'Penurunan UKT', 'Test\r\n'),
(5, 2, 'hai kak', 'Penurunan UKT', 'iya ada apah ya'),
(6, 1, 'hai saya butuh bantuan', 'Penurunan UKT', ''),
(7, 1, 'hai saya ipin', 'Penurunan UKT', ''),
(8, 3, 'hai saya ipin', 'Penurunan UKT', 'hai saya upin'),
(9, 1, 'hayyy ak pusink', 'Pengajuan Proposal', 'ihh kamu kenapa gapapa kah ');

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_beasiswa` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa`
--

INSERT INTO `beasiswa` (`id`, `id_kategori`, `nama_beasiswa`) VALUES
(1, 1, 'Beasiswa Afirmasi Dikti'),
(2, 1, 'Bidik Misi'),
(3, 1, 'BBP PPA'),
(4, 1, 'PPA'),
(5, 2, 'Beasiswa Unggulan CIMB (BU-CIMB)'),
(6, 2, 'Beasiswa Nusantara Cerdas (BNC-BRI)'),
(7, 2, 'Beasiswa OSI (Olimpiade Sains Internasional)'),
(8, 3, 'Beasiswa Djarum'),
(9, 3, 'Beasiswa I-MHERE'),
(10, 3, 'Beasiswa Pertamina'),
(11, 3, 'Beasiswa Bank Indonesia'),
(12, 3, 'Beasiswa Supersemar'),
(13, 1, 'Beasiswa Anak Sehat');

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa_kategori`
--

CREATE TABLE `beasiswa_kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa_kategori`
--

INSERT INTO `beasiswa_kategori` (`id`, `nama_kategori`) VALUES
(1, 'Pemerintah'),
(2, 'Kerjasama'),
(3, 'Perusahaan');

-- --------------------------------------------------------

--
-- Table structure for table `berita_althera`
--

CREATE TABLE `berita_althera` (
  `id_berita_althera` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text DEFAULT NULL,
  `tipe` enum('utama','bawah') NOT NULL DEFAULT 'utama'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita_althera`
--

INSERT INTO `berita_althera` (`id_berita_althera`, `tanggal`, `judul`, `isi`, `tipe`) VALUES
(1, '2024-01-24', 'Lokakarya Penyusunan Rencana Strategis Universitas Althera Tahun 2024', '', 'utama'),
(2, '2024-11-19', 'Seminar Nasional Inovasi dan Teknologi Universitas Althera', '', 'utama'),
(3, '2024-11-14', 'Pameran Karya Mahasiswa Althera (PKMA) 2024', 'Ajang tahunan untuk menampilkan kreativitas dan inovasi mahasiswa dari berbagai fakultas.', 'utama'),
(4, '2024-03-16', 'Althera Bershalawat', 'Kegiatan edukasi keagamaan yang dilaksanakan pukul 19:15 WITA sebagai bagian dari kegiatan spiritual kampus', 'utama'),
(5, '2023-11-24', 'Inovasi dari Althera: Dosen Teknik Ciptakan Alat Deteksi Banjir Berbasis IoT', 'Kontribusi nyata dosen Althera dalam mitigasi bencana dan teknologi ramah lingkungan', 'bawah'),
(6, '2023-11-24', 'Pengabdian Tanpa Henti: Dosen Althera Latih UMKM Desa Digitalisasi Usaha', 'Melalui program pengabdian masyarakat, dosen berdayakan ekonomi lokal dengan pendidikan teknologi.', 'bawah'),
(7, '2023-11-24', 'Internasionalisasi Althera: Dosen Jadi Pembicara di Konferensi Global Pendidikan', 'Prof. Nuraina Althera wakili Indonesia dalam forum akademik internasional di Seoul.', 'bawah'),
(10, '2025-06-03', 'Test', 'qwertyuiopasdfghjklzxcvbnm', 'bawah');

-- --------------------------------------------------------

--
-- Table structure for table `card_beranda`
--

CREATE TABLE `card_beranda` (
  `id_card` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card_beranda`
--

INSERT INTO `card_beranda` (`id_card`, `judul`, `deskripsi`, `gambar`) VALUES
(1, 'Chaenwo ahmad baihaqi raih gelar penghargaan menemukan karya ilmiah\r\nbaru.', 'Dengan adanya karya ilmiah baru cha ewo dapat memudahkan mahasiswa dandosen ketika sidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.', '1.png'),
(4, 'Mahasiswa menciptakan bis bertenaga dari tanah dan pasir', 'Seorang mahasiswa Program Studi Sastra Arab menciptakan bis yang bisa berjalan sejauh 5 Kuadraliun KM menggunakan bahan bakar tanah dan pasir ', '3.png'),
(5, 'Pameran Karya Mahasiswa Althera (PKMA) 2024', 'mahasiswa menciptakan design balallallllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllll llllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllllll', '4.png'),
(6, 'bila pemakan manusiaa rawr', 'bila suka makan manusia berkepala kambing hahahhah ', '2.png');

-- --------------------------------------------------------

--
-- Table structure for table `fakultas`
--

CREATE TABLE `fakultas` (
  `id_fakultas` int(11) NOT NULL,
  `nama_fakultas` varchar(255) DEFAULT NULL,
  `desk_fakultas` varchar(255) DEFAULT NULL,
  `gambar_fakultas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fakultas`
--

INSERT INTO `fakultas` (`id_fakultas`, `nama_fakultas`, `desk_fakultas`, `gambar_fakultas`) VALUES
(100, 'Fakultas Ilmu Komputer', 'Fakultas ini telah berdiri sejak tahun 1983 yang berada di london,terdapat 19.987 Mahasiswa aktif yang ada di fakultas ini, fakultas ini telah meraih juara di berbagai ajang perlombaan internasional dan diakui oleh UNESCO fakultas ilmu komputer ini adalah', 'f1.png'),
(102, 'Fakultas Keperawatan', 'Fakultas ini berdiri sejak 1928 dimana para mahasiswa kedokteran universitas althera telah  banyak meraih piagram penghargaan setiap tahunnya dan beberapa tahun belakangan ini berhasil meraih 73 juara perlombaan tingkat nasional.', 'f2.png'),
(104, 'Fakultas Ilmu Kelautan', 'Fakultas ini berdiri sejak tahun 1984 dimana fakultas ini terletak di tengah kota strategis di london, mahasiswa di fakultas ini kebanyakan adalah hasil dari pertukaran pelajar sebanyak 789.234 rb mahasiswa dan akan bertambah setiap tahunnya.', 'f3.png');

-- --------------------------------------------------------

--
-- Table structure for table `konfigurasi_web`
--

CREATE TABLE `konfigurasi_web` (
  `id_konfigurasi_web` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `nama_univ` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konfigurasi_web`
--

INSERT INTO `konfigurasi_web` (`id_konfigurasi_web`, `foto`, `nama_univ`) VALUES
(1, 'althera.png', 'Universitas Althera');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mhs` int(11) NOT NULL,
  `nama_mhs` varchar(255) NOT NULL,
  `email_mhs` int(11) NOT NULL,
  `no_telp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mhs`, `nama_mhs`, `email_mhs`, `no_telp`) VALUES
(1, 'Olivia', 1, '082115544260'),
(2, 'Bila', 3, '0999999999'),
(3, 'tiara', 4, '012345678');

-- --------------------------------------------------------

--
-- Table structure for table `penelitian`
--

CREATE TABLE `penelitian` (
  `id_penelitian` int(11) NOT NULL,
  `judul_penelitian` varchar(255) NOT NULL,
  `desk_penelitian` varchar(255) NOT NULL,
  `num_penelitian` varchar(255) NOT NULL,
  `img_penelitian` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penelitian`
--

INSERT INTO `penelitian` (`id_penelitian`, `judul_penelitian`, `desk_penelitian`, `num_penelitian`, `img_penelitian`) VALUES
(201, 'Kerja Sama Aja', 'Dengan adanya karya ilmiah baru cha ewo dapat memudahkan mahasiswa dan dosen ketika siidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.', '78', 'image 8.png'),
(202, 'Peneliti Terbaik', 'Dengan adanya karya ilmiah baru cha ewo dapat memudahkan mahasiswa dan dosen ketika siidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.', '69', 'image 10.png');

-- --------------------------------------------------------

--
-- Table structure for table `seleksi_masuk`
--

CREATE TABLE `seleksi_masuk` (
  `id_seleksi_masuk` int(11) NOT NULL,
  `kategori` enum('Sarjana','Diploma') NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seleksi_masuk`
--

INSERT INTO `seleksi_masuk` (`id_seleksi_masuk`, `kategori`, `judul`, `deskripsi`) VALUES
(1, 'Sarjana', 'Seleksi Nasional Berdasarkan Prestasi (SNBP)', 'Seleksi non tulis secara nasional untuk mahasiswa berprestasi.'),
(2, 'Sarjana', 'Seleksi Nasional Berbasis Tes (SNBT)', 'Seleksi tulis nasional serentak oleh PTN.'),
(4, 'Sarjana', 'Seleksi IUP', 'Seleksi non tulis untuk mahasiswa berprestasi dengan sistem internasional.'),
(5, 'Diploma', 'Seleksi Mandiri Diploma', 'Seleksi diploma secara mandiri dengan kelas internasional & Inggris.'),
(6, 'Sarjana', 'SM Jalur Rapot', 'Mahasiswa bisa mendaftar dengan repot legalisir');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`) VALUES
(1, 'olivia@gmail.com', '$2y$10$VZaBBZucCPjhuGaWV9C.meODQjV7e8NHM/4ySmHgQXZ.YTA7iI8E.'),
(3, 'bila@gmail.com', '$2y$10$AdvSQ1Es9QQmsJ/xyoWBPut8.k1MSa9ZlsD2suOoYCGmP.E2R94bW'),
(4, 'tiara@gmil.com', '$2y$10$TYO8WeIWYr33owaUB3NkOu7JC.aOsBX0P.LkHBXK/tXQBxbqqoaIe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `bantuan`
--
ALTER TABLE `bantuan`
  ADD PRIMARY KEY (`id_bantuan`),
  ADD KEY `id_mhs` (`id_mhs`);

--
-- Indexes for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `beasiswa_kategori`
--
ALTER TABLE `beasiswa_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `berita_althera`
--
ALTER TABLE `berita_althera`
  ADD PRIMARY KEY (`id_berita_althera`);

--
-- Indexes for table `card_beranda`
--
ALTER TABLE `card_beranda`
  ADD PRIMARY KEY (`id_card`);

--
-- Indexes for table `fakultas`
--
ALTER TABLE `fakultas`
  ADD PRIMARY KEY (`id_fakultas`);

--
-- Indexes for table `konfigurasi_web`
--
ALTER TABLE `konfigurasi_web`
  ADD PRIMARY KEY (`id_konfigurasi_web`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mhs`),
  ADD KEY `email_mhs` (`email_mhs`);

--
-- Indexes for table `penelitian`
--
ALTER TABLE `penelitian`
  ADD PRIMARY KEY (`id_penelitian`);

--
-- Indexes for table `seleksi_masuk`
--
ALTER TABLE `seleksi_masuk`
  ADD PRIMARY KEY (`id_seleksi_masuk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bantuan`
--
ALTER TABLE `bantuan`
  MODIFY `id_bantuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `beasiswa_kategori`
--
ALTER TABLE `beasiswa_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `berita_althera`
--
ALTER TABLE `berita_althera`
  MODIFY `id_berita_althera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `card_beranda`
--
ALTER TABLE `card_beranda`
  MODIFY `id_card` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fakultas`
--
ALTER TABLE `fakultas`
  MODIFY `id_fakultas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `konfigurasi_web`
--
ALTER TABLE `konfigurasi_web`
  MODIFY `id_konfigurasi_web` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mhs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `penelitian`
--
ALTER TABLE `penelitian`
  MODIFY `id_penelitian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- AUTO_INCREMENT for table `seleksi_masuk`
--
ALTER TABLE `seleksi_masuk`
  MODIFY `id_seleksi_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bantuan`
--
ALTER TABLE `bantuan`
  ADD CONSTRAINT `bantuan_ibfk_1` FOREIGN KEY (`id_mhs`) REFERENCES `mahasiswa` (`id_mhs`);

--
-- Constraints for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD CONSTRAINT `beasiswa_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `beasiswa_kategori` (`id`);

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`email_mhs`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
