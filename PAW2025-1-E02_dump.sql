-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2025 at 12:31 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `id_admin` int NOT NULL,
  `username_admin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password_admin` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gambar_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`id_admin`, `username_admin`, `password_admin`, `email`, `gambar_admin`) VALUES
(5, 'sasa123', 'ec8302815feb49b47507da3f0a1f2a8f1b089123ced9c7b99fc3a13263c89649', 'diaz@gmail.com', ''),
(6, 'diaz4506', '3aa4b4173e886b2e2526b6fd1f3e3a88bb52b7b1ef33f42113e82470030683f7', 'diazpratama@gmail.com', 'nailong.jpg'),
(7, 'raka123', 'e1671bb95249775ee813ebe94b274a3a2f6005d4da8abc1bc2c5dc83aae79355', 'raka45@gmail.com', ''),
(12, 'admin123', '06c2a33166cc7c67847c14a58f3c4cdb731090194380699659f40c2fcd3fdf11', 'admin@gmail.com', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int NOT NULL,
  `judul` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `penerbit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `penulis` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `halaman` int NOT NULL,
  `status_buku` enum('Tersedia','Tidak Tersedia') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stok` int NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` enum('Fiksi','Non-Fiksi','Pendidikan','Jurnal','Ensiklopedia','Psikologi','Pertanian') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penerbit`, `penulis`, `tanggal_terbit`, `halaman`, `status_buku`, `stok`, `gambar`, `kategori`) VALUES
(27, 'Cantik Itu Luka', 'Gramedia Pustaka Utama', 'Eka Kurniawan', '2002-09-01', 480, 'Tersedia', 9, 'cantikItuLuka.jpg', 'Fiksi'),
(28, 'Danur: I Can See Ghosts', 'Bukune', 'Risa Saraswati', '2011-05-10', 210, 'Tersedia', 0, 'danur.jpg', 'Fiksi'),
(29, 'Filosofi Teras', 'Kompas', 'Henry Manampiring', '2018-10-15', 340, 'Tersedia', 2, 'filosofiTeras.jpg', 'Non-Fiksi'),
(30, 'IPA Biologi SMA Kelas X', 'Erlangga', 'Tim Penyusun Erlangga', '2016-07-01', 280, 'Tersedia', 3, 'ipaBiologi.jpg', 'Pendidikan'),
(31, 'Janji (Novel)', 'Gramedia Literasi', 'Tere Liye', '2020-12-01', 394, 'Tersedia', 9, 'janji.jpg', 'Fiksi'),
(32, 'Laut Bercerita', 'Kepustakaan Populer Gramedia', 'Leila S. Chudori', '2017-10-15', 379, 'Tidak Tersedia', 8, 'lautBercerita.jpg', 'Fiksi'),
(33, 'MDPL 3726', 'Hikari Press', 'Fiersa Besari', '2019-05-01', 260, 'Tersedia', 1, 'mdpl3726.jpg', 'Fiksi'),
(34, 'Rumah Lebah', 'Matahari', 'Erlita Pratiwi', '2021-03-01', 220, 'Tersedia', 7, 'rumahLebah.jpg', 'Fiksi'),
(36, 'Animal Farm', 'Norris Book', 'George Orwell', '2024-07-26', 148, 'Tersedia', 3, 'animalFarm.jpg', 'Fiksi'),
(37, 'The Alchemist', 'Gramedia Pustaka Utama', 'Paulo Coelho', '2021-08-21', 224, 'Tersedia', 4, 'theAlchemist.jpg', 'Fiksi'),
(38, 'Atomic Habits', 'PT Gramedia Pustaka Utama', 'James Clear', '2019-09-16', 340, 'Tersedia', 4, 'atommicHabits.jpg', 'Non-Fiksi'),
(39, 'Sebuah seni untuk bersikap bodo amat', 'Gramedia Widiasarana Indonesia', 'Mark Manson', '2022-03-09', 256, 'Tersedia', 5, 'Sebuah-seni-untuk-bersikap-bodoh-amat.jpg', 'Non-Fiksi'),
(42, 'Bahasa Inggris SMP', 'Buku Sekolah ', 'Siti Wachidah, Asep Gunawan ', '2017-01-15', 241, 'Tersedia', 10, 'bingSMP.jpg', 'Pendidikan'),
(43, 'Bahasa Indonesia SMP', 'Buku Sekolah', 'E. Kosasih', '2016-02-16', 194, 'Tersedia', 10, 'bindoSMP.jpg', 'Pendidikan'),
(44, 'Bahasa Indonesia SD', 'Erlangga', 'Yuli Rulani Khatimah', '2019-01-15', 241, 'Tersedia', 10, 'bIndoSD.jpg', 'Pendidikan'),
(45, 'Biologi SMA', 'Eralangga', 'DRA. IRNANINGTYAS', '2016-07-01', 304, 'Tersedia', 9, 'bioSMA.jpg', 'Pendidikan'),
(46, 'Fisika SMA', 'Yrama Widya', 'Diyantari', '2016-12-29', 168, 'Tersedia', 9, 'fisikaSMA.jpg', 'Pendidikan'),
(47, 'Geografi SMA', 'Erlangga', 'Wardiyatmoko dan Eka Sudarba', '1992-10-21', 237, 'Tersedia', 10, 'geografiSMA.jpg', 'Pendidikan'),
(48, 'Diriku SD', 'Kementerian Pendidikan dan Kebudayaan Republik Ind', 'Yusfina Hendrifiana', '2017-07-26', 170, 'Tersedia', 10, 'DirikuSD.jpg', 'Pendidikan'),
(49, 'Ilmu Pengetahuan Alam dan Sosial', 'Kementerian Pendidikan Kebudayaan Riset dan Teknol', 'Amalia Fitri', '2022-10-10', 200, 'Tersedia', 10, 'ipasSD.jpg', 'Pendidikan'),
(50, 'Kimia SMA', 'Erlangga', 'Unggul Sudarmo', '2022-04-27', 272, 'Tersedia', 10, 'kimiaSMP.jpg', 'Pendidikan'),
(51, 'Matematika SMP', 'Kemendikbudristek', ' Tim Gakko Tosho', '2021-06-10', 268, 'Tersedia', 10, 'mtkSMP.jpg', 'Pendidikan'),
(52, 'Segala Yang Diisap Langit', 'Bentang Pustaka', 'Pinto Anugerah', '2021-07-30', 144, 'Tersedia', 10, 'segalayangdiisaplangit.jpg', 'Fiksi'),
(53, 'Kancil dan Buaya', 'Bestari Buana Murni', 'Rahimidin Zahari', '2016-11-20', 48, 'Tersedia', 10, 'kancildanbuaya.jpg', 'Fiksi'),
(54, 'Si Anak Cahaya', 'Republika', 'Tere Liye', '2018-10-13', 424, 'Tersedia', 10, 'Sianakcahaya.jpg', 'Fiksi'),
(55, 'Perahu Kertas', 'Bentang Pustaka', 'Dhewiberta', '2009-07-29', 444, 'Tersedia', 10, 'perahukertas.jpg', 'Fiksi'),
(56, 'Planet Luna', 'Laksana', 'Arya Lawa Manuaba', '2019-07-15', 104, 'Tersedia', 10, 'planetluna.jpg', 'Fiksi'),
(57, 'Koala Kumal', 'Raditya Dika', 'Gagas', '2023-01-18', 247, 'Tersedia', 10, 'koalakumal.jpg', 'Fiksi'),
(58, 'Tentang Kamu', 'Republika', 'Tere Liye', '2016-12-10', 524, 'Tersedia', 10, 'tentangkamu.jpg', 'Fiksi'),
(59, 'Negeri 5 Menara', 'Gramedia Pustaka Utama', 'Ahmad Fuadi', '2025-09-25', 432, 'Tersedia', 10, 'negeri5menara.jpg', 'Fiksi'),
(60, 'Pulang', 'Gramedia', 'Leila S. Chudori', '2024-06-28', 461, 'Tersedia', 10, 'pulang.jpg', 'Fiksi'),
(61, 'Putih Biru', 'Elex Media Komputindo', 'Ray Antariksa Yasmine', '2020-02-20', 264, 'Tersedia', 10, 'putihbiru.jpg', 'Fiksi'),
(62, 'Sistem Informasi Persediaan Barang dan Penjualan Pada Bengkel Matahari Motor', 'METIK JURNAL', 'Hendro', '2020-06-30', 7, 'Tersedia', 10, 'metik.png', 'Jurnal'),
(63, 'Penerapan Metode Analytical Hierarchy Process (AHP) Dalam Sistem Pendukung Keputusan Penilaian Kinerja Guru', 'METIK JURNAL', 'M. Andhi Rohmat Basuki', '2021-06-30', 7, 'Tersedia', 10, 'metik.png', 'Jurnal'),
(64, 'Caffe Menu Ordering Information System Using QR-Code', 'J INTECH', 'Andrian Eko Widodo', '2022-06-30', 9, 'Tersedia', 10, 'jintech(1).png', 'Jurnal'),
(65, 'Sistem Informasi Pengaduan Sosial Pada Dinas Sosial Kota Malang', 'J INTECH', 'Baiq Farida Nolawangi', '2020-06-30', 6, 'Tersedia', 9, 'jintech(1).png', 'Jurnal'),
(66, 'Sistem pendukung keputusan pemilihan tanaman pangan berbasis web dengan Fuzzy Weighted Product', 'SIMANTEC', 'Aldegunda Naisali', '2025-12-01', 16, 'Tersedia', 10, 'jsc.png', 'Jurnal'),
(67, 'Penerapan analisis sentimen opini masyarakat terhadap ulasan aplikasi Grab pada google play store menggunakan Algoritma Naive Bayes', 'SIMANTEC', 'Bella Audrey Zadia', '2025-12-01', 10, 'Tersedia', 10, 'jsc.png', 'Jurnal'),
(68, 'Music Therapy and Emotional Well-being: A Narrative Review of Global Practices and Outcomes', 'Harmonia', 'Ramadhina Ulfa Nuristama', '2024-08-31', 15, 'Tersedia', 10, 'harmonia.png', 'Jurnal'),
(69, 'Music, Identity, and Social Justice: A Narrative Review of Contemporary Approaches', 'Harmonia', 'Sufi Ikrima Saadah', '2024-02-28', 13, 'Tersedia', 10, 'harmonia.png', 'Jurnal'),
(70, 'Green Marketing and Digital Marketing Strategies in Increasing Sales Products NTB Waste Bank', 'BASKARA', 'Ridho Rafqi Ilhamalimy', '2023-10-29', 16, 'Tersedia', 10, 'baskara.png', 'Jurnal'),
(71, 'Financial Literacy, Income and Self-Control on Financial Management Behavior of Generation Z', 'BASKARA', 'Citra Anjani, Darto Darto', '2023-04-12', 13, 'Tersedia', 10, 'baskara.png', 'Jurnal'),
(72, 'Change Your Habits', 'Caesar Media Pustaka', 'Isnaeni DK', '2018-10-09', 228, 'Tersedia', 5, 'changeHabits.jpg', 'Non-Fiksi'),
(73, 'Bicara Itu Ada Seninya', 'Bhuana Ilmu Populer', 'Oh Su Hyang', '2016-10-20', 256, 'Tersedia', 7, 'bicaraAdaSeni.jpg', 'Non-Fiksi'),
(74, 'Jangan Membuat Masalah Kecil Jadi Masalah Besar', 'Gramedia Pustaka Utama', 'Richard Carlson', '2019-05-20', 256, 'Tersedia', 7, 'janganMembuatMasalah.png', 'Non-Fiksi'),
(75, 'Loving The Wounded Soul', 'Gramedia Pustaka Utama', 'Regis Machdy', '2019-10-30', 324, 'Tersedia', 10, 'loving.jpeg', 'Non-Fiksi'),
(76, 'How To Win Friends and Influence People', 'Gramedia Pustaka Utama', 'Dale Carnegie', '2019-10-02', 332, 'Tersedia', 5, 'How.jpeg', 'Non-Fiksi'),
(77, 'How The Secret Changed My Life', 'Gramedia Pustaka Utama', 'Rhonda Byrne', '2017-05-29', 332, 'Tersedia', 5, 'secret.jpg', 'Non-Fiksi'),
(78, 'Hidup Sukses dengan Lima Jari Edisi Terbaru', 'RAKYAT MERDEKA BOOKS', 'Agun Gunandjar Sudarsa', '2021-04-22', 144, 'Tersedia', 5, 'hiduplimajari.jpeg', 'Non-Fiksi'),
(79, 'Today Matters', 'Mic Publishing', 'John C. Maxwell', '2018-01-03', 317, 'Tersedia', 5, 'today.jpg', 'Non-Fiksi'),
(80, 'The Life Changing Magic Of Tidying Up', 'Bentang Pustaka', ' Marie Kondo', '2016-07-18', 224, 'Tersedia', 5, 'thelife.jpg', 'Non-Fiksi'),
(81, 'Think And Grow Rich', 'Gramedia Pustaka Utama', ' Napoleon Hill', '2019-05-27', 402, 'Tersedia', 5, 'think.jpg', 'Non-Fiksi'),
(82, 'Berani Tidak Disukai', 'Gramedia Pustaka Utama', 'Ichiro Kishimi, Fumitake Koga', '2019-10-09', 352, 'Tersedia', 5, 'berani.jpg', 'Non-Fiksi'),
(83, 'Segala-galanya Ambyar', 'Gramedia Widiasarana Indonesia', 'Mark Manson', '2020-02-12', 368, 'Tersedia', 5, 'ambyar.jpg', 'Non-Fiksi'),
(84, 'The Power Of Habit', 'Kepustakaan Populer Gramedia', 'Charles Duhigg', '2019-07-12', 392, 'Tersedia', 5, 'habit.jpg', 'Non-Fiksi'),
(85, 'Mega Bank UTBK SBMPTN Soshum 2023', 'Kawah Media', 'THE KING EDUKA, TIM MITRASISWA', '2022-07-15', 658, 'Tersedia', 10, 'soshum.png', 'Pendidikan'),
(86, 'Mega Bank UTBK SBMPTN Saintek 2023', 'Kawah Media', 'THE KING EDUKA, TIM MITRASISWA', '2022-07-15', 658, 'Tersedia', 10, 'saintek.jpeg', 'Pendidikan'),
(87, 'Strategi Sukses UTBK SBMPTN SAINTEK 2023', 'Genta Smart', 'Tim Master Eduka', '2023-10-01', 658, 'Tersedia', 10, 'Strategi_Sukses_Utbk_Sbmptn_Saintek_2023.jpg', 'Pendidikan'),
(88, 'The Lean Startup', 'Bentang Pustaka', 'Eric Ries', '2022-02-04', 376, 'Tersedia', 10, 'thelean.jpg', 'Non-Fiksi'),
(89, 'Marketing 4.0: Bergerak dari Tradisional ke Digita', 'Gramedia Pustaka Utama', 'Philip Kotler', '2019-01-07', 192, 'Tersedia', 10, 'marketing.jpeg', 'Non-Fiksi'),
(90, 'Setiap Pebisnis Harus Punya Buku Ini', 'Elex Media Komputindo', 'Dini Hertita', '2022-02-02', 216, 'Tersedia', 5, 'bisnis.jpg', 'Non-Fiksi'),
(91, 'Psikologi Politik', 'Penerbit Buku Kompas', 'WHINDA YUSTISIA', '2021-01-20', 150, 'Tersedia', 5, 'psikologipolitik.jpg', 'Psikologi'),
(92, 'Ensiklopedia Pengetahuan Pertamaku: Laut', 'Bhuana Ilmu Populer', 'Polly Cheesema', '2022-05-29', 48, 'Tersedia', 9, 'laut.jpg', 'Ensiklopedia'),
(93, 'Segala Sesuatu Yang Perlu Anda Ketahui Tentang Psikologi', 'Gramedia Pustaka Utama', 'Alan Porter', '2020-03-30', 256, 'Tersedia', 5, 'alanPsikolog.jpg', 'Psikologi'),
(94, 'Sejarah Psikologi: Perkembangan Perspektif Teoritis', 'Gramedia Pustaka Utama', 'Irwanto, Ph.D', '2018-10-15', 392, 'Tersedia', 7, 'sejarahPsikolog.jpeg', 'Psikologi'),
(95, 'Ensiklopedia 4D Junior: Antariksa Menakjubkan (Incredible Space)', 'Gramedia Pustaka Utama', 'Devar Entertaiment', '2022-03-28', 44, 'Tersedia', 10, 'antariksa.jpg', 'Ensiklopedia'),
(96, 'Ensiklopedia 4D Junior: Tubuh Kita (My Body)', 'Gramedia Pustaka Utama', 'Devar Entertaiment', '2022-03-28', 44, 'Tersedia', 5, 'Tubuh_Kita_cover_FINAL_R1-1.jpg', 'Ensiklopedia'),
(99, 'Panduan Lengkap Dan Praktis Budidaya Jagung Manis Yang Paling Menguntungkan', 'Garuda Pustaka', 'IMROATUS SHOLIKHA', '2019-05-20', 100, 'Tersedia', 5, 'jagungmanis.jpg', 'Pertanian'),
(100, 'Merawat Aglaonema : Sri Rejeki Pembawa Hoki', 'Kawah Media', 'Tim Agromate', '2021-02-24', 100, 'Tersedia', 5, 'merawat.jpg', 'Pertanian'),
(101, 'Budidaya Dan Bisnis Jamur Tiram', 'BCI MEDIA', 'Yusnu Iman Nurhakim', '2021-04-10', 94, 'Tersedia', 5, 'jamurTiram.jpg', 'Fiksi'),
(102, 'Wow! Ensiklopedia 4D: Dunia Hewan', 'Gramedia Pustaka Utama', 'Devar Entertainment', '2021-02-20', 68, 'Tersedia', 5, 'duniahewan.jpg', 'Ensiklopedia'),
(103, 'Ensiklopedia 4D: Dunia Bawah Laut', 'Gramedia Pustaka Utama', 'Devar Entertaiment', '2019-10-28', 44, 'Tersedia', 5, 'bawahlaut.jpg', 'Ensiklopedia'),
(104, 'Ensiklopedia 4D: Tubuh Manusia', 'Gramedia Pustaka Utama', 'Devar Entertainment', '2020-06-04', 88, 'Tersedia', 4, 'manusia(1).jpg', 'Ensiklopedia');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `status_peminjaman` enum('Dipinjam','Dikembalikan','Diproses') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_buku` int NOT NULL,
  `id_pemustaka` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `tanggal_peminjaman`, `tanggal_pengembalian`, `status_peminjaman`, `id_buku`, `id_pemustaka`) VALUES
(93, '2025-11-27', '2025-12-02', 'Dipinjam', 36, 12),
(94, '2025-11-27', '2025-12-02', 'Dikembalikan', 39, 13),
(95, '2025-11-27', '2025-12-02', 'Dikembalikan', 39, 14),
(96, '2025-11-28', '2025-12-03', 'Dikembalikan', 38, 15),
(97, '2025-11-28', '2025-12-03', 'Diproses', 27, 12),
(98, '2025-11-28', '2025-12-03', 'Diproses', 27, 12),
(99, '2025-11-28', '2025-12-03', 'Dipinjam', 45, 18),
(100, '2025-11-28', '2025-12-03', 'Dipinjam', 28, 18),
(101, '2025-11-28', '2025-12-03', 'Dipinjam', 38, 18),
(102, '2025-11-28', '2025-12-03', 'Dipinjam', 65, 18),
(103, '2025-11-28', '2025-12-03', 'Dipinjam', 46, 18),
(104, '2025-11-29', '2025-12-04', 'Dipinjam', 92, 19),
(105, '2025-11-29', '2025-12-04', 'Dikembalikan', 38, 20),
(106, '2025-12-01', '2025-12-06', 'Diproses', 104, 19),
(107, '2025-12-01', '2025-12-06', 'Dipinjam', 29, 19),
(108, '2025-12-01', '2025-12-06', 'Dikembalikan', 28, 19),
(109, '2025-12-01', '2025-12-06', 'Dipinjam', 28, 12);

-- --------------------------------------------------------

--
-- Table structure for table `pemustaka`
--

CREATE TABLE `pemustaka` (
  `id_pemustaka` int NOT NULL,
  `username_pemustaka` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password_pemustaka` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email_pemustaka` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `no_telepon` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_kelamin` enum('P','L') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar_pemustaka` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemustaka`
--

INSERT INTO `pemustaka` (`id_pemustaka`, `username_pemustaka`, `password_pemustaka`, `email_pemustaka`, `no_telepon`, `alamat`, `jenis_kelamin`, `gambar_pemustaka`) VALUES
(12, 'diaz1234', '541e984103d4099bb8383050c56d511e733d85e6ab889a1c363ced651762eee0', 'daz@gmail.com', '0895379256353', 'klaten', 'L', NULL),
(13, 'semangat_tmn2', 'bfccc9687e595e52d47909ca74e16e504ad4d0b70c7da5145e8db07814ba958f', 'anin@gmail.com', '0875574378945', 'Sidoarjoo', 'P', NULL),
(14, 'sasaAteng321', 'dd09b91d911b34a96e42431d4f4f4cec58bad214932bc4380f7fd541e2da8559', 'sasaAteng321@email.com', '085648350318', 'kamal', 'P', 'rizki.jpeg'),
(15, 'sasa88', '2d325a8471508c921704d5944171d50543bd32d62d214fe87fb1fdfc25b82551', 'ssa88@gmail.com', '085648350318', 'kamal', 'P', 'rizki.jpeg'),
(16, 'dudung88', '650e1dfb3afe55d925bdac35e72bf71acec3c30c89b96f2316b089b79cbefe12', 'dudung898@gmail.com', '085648350312', 'Surabaya', 'L', NULL),
(17, 'pratama1234', 'bee5688aea66a47460b19c76f8f199c6b9585eb726f8322b1429793863609ca2', 'diazrizkipratama99@gmail.com', '089678756799', 'klaten', 'L', 'MILLA (18).JPG'),
(18, 'ldr12345', '1fe2cc612d4153aa340af67c56729c93ec5004671bf191f5c3e855009e743df5', 'ldr12345@email.com', '085648350318', 'kamal', 'P', NULL),
(19, 'pemustaka123', '4b7914bea3a080f6c9eb34234b4a4318cffa644e19c41e54bcc68ab9941eb8b6', 'pemustaka@gmail.com', '081234567890', 'Jakarta', 'P', NULL),
(20, 'raka123', '81ed0de289c108c66ab1202e15ee65b12bd88f8483f444cc74de8f539099bea3', 'diaz@gmail.com', '081234567892', 'bangkalan', 'L', 'antariksa.jpg'),
(21, 'lupaLagi8', 'ea521d962e3e784776a445680dcdfc35fab8503b5cd824e0c03e504682a7c260', 'lupaLagi8@email.com', '085648350318', 'kamal', 'P', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_pemustaka` (`id_pemustaka`);

--
-- Indexes for table `pemustaka`
--
ALTER TABLE `pemustaka`
  ADD PRIMARY KEY (`id_pemustaka`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrator`
--
ALTER TABLE `administrator`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `pemustaka`
--
ALTER TABLE `pemustaka`
  MODIFY `id_pemustaka` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`id_pemustaka`) REFERENCES `pemustaka` (`id_pemustaka`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
