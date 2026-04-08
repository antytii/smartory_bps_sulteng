-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Okt 2022 pada 09.03
-- Versi server: 10.4.17-MariaDB
-- Versi PHP: 7.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bps_7205_smart_inventory`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `NIP` varchar(18) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `password` varchar(256) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `aktif` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`NIP`, `Username`, `password`, `remember_token`, `aktif`) VALUES
('999060800', 'admin', '$2y$10$iEeKgY9zJRYUdmj8zDF8geVgM7O4zmCNZMG1nc2Sf9NGgRAX8oSr6', NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `KodeKategori` int(10) NOT NULL,
  `Kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori_barang`
--

INSERT INTO `kategori_barang` (`KodeKategori`, `Kategori`) VALUES
(1, 'Komputer Hardware'),
(2, 'Software'),
(3, 'Elektronik Device'),
(4, 'Furnitur'),
(5, 'Kendaraan'),
(6, 'Consumable items'),
(10, 'Lainnya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_barang`
--

CREATE TABLE `master_barang` (
  `KodeBarang` int(10) NOT NULL,
  `NamaBarang` varchar(255) NOT NULL,
  `Merk` varchar(100) DEFAULT NULL,
  `KodeRuangan` varchar(4) NOT NULL,
  `KodeKategori` int(10) NOT NULL,
  `KodeSubKategori` varchar(5) NOT NULL,
  `Catatan` varchar(255) DEFAULT NULL,
  `Bergerak` tinyint(1) NOT NULL,
  `StatusAktif` tinyint(1) DEFAULT NULL,
  `Foto` varchar(255) DEFAULT NULL,
  `PemilikSekarang` varchar(18) DEFAULT NULL,
  `Warna` varchar(255) DEFAULT NULL,
  `TanggalRusak` date DEFAULT NULL,
  `IdPengadaan` int(10) NOT NULL,
  `IdSpekDevice` int(10) DEFAULT NULL,
  `IdSpekKendaraan` int(10) DEFAULT NULL,
  `IdSpekFurniture` int(10) DEFAULT NULL,
  `Kualitas` varchar(30) DEFAULT NULL,
  `SerialNumber` varchar(100) DEFAULT NULL,
  `Stock` int(11) NOT NULL DEFAULT 1,
  `Satuan` varchar(20) DEFAULT NULL,
  `uat` varchar(20) DEFAULT NULL,
  `uat_tdksesuai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_barang`
--

INSERT INTO `master_barang` (`KodeBarang`, `NamaBarang`, `Merk`, `KodeRuangan`, `KodeKategori`, `KodeSubKategori`, `Catatan`, `Bergerak`, `StatusAktif`, `Foto`, `PemilikSekarang`, `Warna`, `TanggalRusak`, `IdPengadaan`, `IdSpekDevice`, `IdSpekKendaraan`, `IdSpekFurniture`, `Kualitas`, `SerialNumber`, `Stock`, `Satuan`, `uat`, `uat_tdksesuai`) VALUES
(60, 'Kertas A4 80 gram', NULL, '12', 6, '6001', NULL, 1, 1, NULL, NULL, NULL, NULL, 88, NULL, NULL, NULL, 'Sangat baik', NULL, 4, 'rim', NULL, NULL),
(62, 'hp132', 'hp132', '6', 1, '1004', NULL, 0, 1, 'invent-images//62-invent.jpg', NULL, NULL, '1970-01-01', 57, NULL, NULL, NULL, 'Sangat baik', NULL, 1, NULL, '1', NULL),
(64, 'Tablet PC', 'Samsung S21', '7', 1, '1004', NULL, 1, 1, 'invent-images//64-invent.jpg', '198301292007011001', 'Hitam', '1970-01-01', 57, NULL, NULL, NULL, 'Sangat baik', '123456789098765', 1, NULL, '1', NULL),
(65, 'Laptop HP', 'HP/123', '4', 1, '1001', NULL, 0, 1, NULL, '999060805', 'Hitam', NULL, 89, NULL, NULL, NULL, 'Sangat baik', '1234567890', 1, NULL, '1', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_fungsi`
--

CREATE TABLE `master_fungsi` (
  `KodeFungsi` varchar(4) NOT NULL,
  `Fungsi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_fungsi`
--

INSERT INTO `master_fungsi` (`KodeFungsi`, `Fungsi`) VALUES
('1', 'Kepala BPS'),
('2', 'Fungsi Produksi'),
('3', 'Bagian Umum'),
('4', 'Bagian Tata Usaha'),
('5', 'Fungsi IPDS'),
('6', 'Fungsi Distribusi'),
('7', 'Fungsi Statistik Sosial'),
('8', 'Fungsi Neraca');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_jabatan`
--

CREATE TABLE `master_jabatan` (
  `KodeJabatan` varchar(4) NOT NULL,
  `NamaJabatan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_jabatan`
--

INSERT INTO `master_jabatan` (`KodeJabatan`, `NamaJabatan`) VALUES
('1', 'Kepala BPS '),
('3', 'Koordinator'),
('4', 'Sub Koordinator'),
('5', 'Staff');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_kantor`
--

CREATE TABLE `master_kantor` (
  `KodeWilayah` varchar(4) NOT NULL,
  `NamaKantor` varchar(255) NOT NULL,
  `Kabkot` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_kantor`
--

INSERT INTO `master_kantor` (`KodeWilayah`, `NamaKantor`, `Kabkot`) VALUES
('7200', 'BPS Provinsi Sulawesi Tengah', 'Palu'),
('7201', 'BPS Kabupaten Banggai Kepulauan', 'Banggai Kepulauan'),
('7202', 'BPS Kabupaten Banggai', 'Banggai'),
('7203', 'BPS Kabupaten Morowali', 'Morowali'),
('7204', 'BPS Kabupaten Poso', 'Poso'),
('7205', 'BPS Kabupaten Donggala', 'Donggala'),
('7206', 'BPS Kabupaten Toli-toli', 'Toli-toli'),
('7207', 'BPS Kabupaten Buol', 'Buol'),
('7208', 'BPS Kabupaten Parigi Moutong', 'Parigi Moutong'),
('7209', 'BPS Kabupaten Tojo Una-una', 'Tojo Una-una'),
('7210', 'BPS Kabupaten Sigi', 'Sigi'),
('7211', 'BPS Kabupaten Banggai Laut', 'Banggai Laut'),
('7212', 'BPS Kabupaten Morowali Utara', 'Morowali Utara'),
('7213', 'BPS Kota Palu', 'Palu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_pegawai`
--

CREATE TABLE `master_pegawai` (
  `NIP` varchar(18) NOT NULL,
  `Nama` varchar(255) NOT NULL,
  `KodeWilayah` varchar(4) DEFAULT NULL,
  `KodeFungsi` varchar(4) DEFAULT NULL,
  `Pangkat` varchar(50) DEFAULT NULL,
  `Golongan` varchar(50) DEFAULT NULL,
  `KodeJabatan` varchar(4) DEFAULT NULL,
  `Foto` varchar(255) DEFAULT NULL,
  `NomorHP` varchar(14) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `Username` varchar(50) NOT NULL,
  `password` varchar(256) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `aktif` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_pegawai`
--

INSERT INTO `master_pegawai` (`NIP`, `Nama`, `KodeWilayah`, `KodeFungsi`, `Pangkat`, `Golongan`, `KodeJabatan`, `Foto`, `NomorHP`, `role`, `email`, `Username`, `password`, `remember_token`, `aktif`) VALUES
('196606071993021001', 'Drs. Simon Sapary M.Sc', '7200', '1', 'Pembina Utama', 'IV/e', '1', NULL, NULL, 'employee', 'simon_sapary@bps.go.id', 'simon_sapary', '$2a$10$WjBfuvmunvOgDrjirZNAduidWbDr6sxtSHCkEJ2..qvdKnQ/.85tu', NULL, 1),
('196801161989031006', 'Enos Rombe', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//196801161989031006.jpg', NULL, 'employee', 'enos.rombe@bps.go.id', 'enos.rombe', '$2y$10$sWoD7OE0txB5EdbvE7bdm.ilYY4sjHAsuwgNPl4uFN4EfkbDu3WWy', NULL, 1),
('196909031989031002', 'Robert Andries Gabriel SE', '7200', '4', 'Penata', 'III/c', '4', 'profil-picture//196909031989031002.jpg', NULL, 'employee', 'robert_ag@bps.go.id', 'robert_ag', '$2y$10$a434SQgcDwy/xPB6FJMZWedoGgMidFJcpvXuuFWDk.jtkSHK4wEum', NULL, 1),
('197008111992032005', 'Masmah', '7200', '4', 'Penata Muda', 'III/b', '5', 'profil-picture//197008111992032005.jpg', NULL, 'employee', 'masmah@bps.go.id', 'masmah', '$2y$10$/IWb9cPJRRvg6WldOIVWGOFAoH7Cljtu3Asg5zvVbxSHuiWB93YbK', NULL, 1),
('197104182007012005', 'Tuti Kadariah S.Sos', '7200', '4', 'Penata Muda', 'III/b', '5', 'profil-picture//197104182007012005.jpg', NULL, 'employee', 'tuti.ka@bps.go.id', 'tuti.ka', '$2y$10$dfKl.5Gf5A07ztBG.lSsCuMaUHKyfzA0RAazt4VAs2dt8Dlv5DIdi', NULL, 1),
('197203082007011002', 'Mustakim', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//197203082007011002.jpg', NULL, 'employee', 'mustakim2@bps.go.id', 'mustakim2', '$2y$10$hPa.IRFHLdPoF9MIo94s0.NVnxZo1Mq2PxcCRdz1Ls9yuYhPgHm6O', NULL, 1),
('197308251993121001', 'Gladius Alfonsus SST', '7200', '7', 'Pembina', 'IV/a', '4', 'profil-picture//197308251993121001.jpg', NULL, 'employee', 'alfon@bps.go.id', 'alfon', '$2y$10$nYe.N94mO.iWpYCkJ.Bh8uJ7W9J32CaCG52ppevTCfPrdwZedMNsq', NULL, 1),
('197705052011011011', 'Salahudin SE', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//197705052011011011.jpg', NULL, 'employee', 'salahudin@bps.go.id', 'salahudin', '$2y$10$jRFGJ1lVKHSj1.3xGdnJiuii2k1wt1lBwr9/RsNaMieW7l7QVUaXW', NULL, 1),
('197804052000121001', 'Mohamad Fadlian Syah SST, M.Si.', '7200', '7', 'Pembina', 'VI/a', '3', 'profil-picture//197804052000121001-pp.jpg', NULL, 'employee', 'mfadli@bps.go.id', 'mfadli', '$2y$10$D64ltyrkNnEWw7hggukD8.7idZz1hFMuRgzYkh5gVQFU.bZWZiRk.', NULL, 1),
('198005092006041003', 'Muhammad Saiful', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//198005092006041003.jpg', NULL, 'employee', 'm.saiful@bps.go.id', 'm.saiful', '$2y$10$U4QLsbhgH5VdR73w97eryO72P/3buLsuBqaHy6pCBoaba7dkj8igC', NULL, 1),
('198209232009021002', 'Luhur Partomo Hudoyo S.Si, M.Stat', '7200', '4', 'Penata Tk.I', 'III/d', '4', 'profil-picture//198209232009021002.jpg', NULL, 'employee', 'luhurph@bps.go.id', 'luhurph', '$2y$10$3qg4PuZwbAdUe7QNRhNNr.9NLPW3YYdru/DgdTfV68AXiW4QUWQhS', NULL, 1),
('198301292007011001', 'Muhammad Zein SST', '7200', '4', 'Penata', 'III/c', '4', 'profil-picture//198301292007011001.jpg', NULL, 'admin1', 'zein@bps.go.id', 'zein', '$2y$10$rGDr9bTe7pVLWjxzpCejEuauEtmQazB0lv2Zzwbf2Joaax6A26j5G', NULL, 1),
('198309052010032001', 'Asmawati S.Si', '7200', '4', 'Penata Tk.I', 'III/d', '5', 'profil-picture//198309052010032001.jpg', NULL, 'employee', 'wathie@bps.go.id', 'wathie', '$2y$10$VIiv4YisLHahm/0EQWJrS.DWADAl2hqBuGYF7PMpgEpSjYpwqYO/.', NULL, 1),
('198311102006021004', 'Muhammad Fauzan Akbar SST, M.Stat', '7200', '4', 'Penata Tk.I', 'III/d', '5', 'profil-picture//198311102006021004.jpg', NULL, 'employee', 'fauzanakbar@bps.go.id', 'fauzanakbar', '$2y$10$SUK8MmY6Vp9BPFdzM3.9LeDfk0GiyqJfRSsD7dNCLIbk/228jtIye', NULL, 1),
('198403012007012005', 'Fima Anggadini SST, M.P.W', '7200', '7', 'Pembina', 'IV/a', '4', 'profil-picture//198403012007012005.jpg', NULL, 'employee', 'fima@bps.go.id', 'fima', '$2y$10$eo3dLSx/JrUJjyHweMiz9O0BIYSWcavQP2nbJvNCsNuL.iAS.WhD6', NULL, 1),
('198405022007012007', 'Lustiawaty Achmad SST, MPWP', '7200', '4', 'Penata', 'III/c', '4', 'profil-picture//198405022007012007.jpg', NULL, 'employee', 'lustia@bps.go.id', 'lustia', '$2y$10$TXTTnBJftKkfyxMHqqloUO.DSDAFEFkws2BKy70TGgwb5zx6s6A5S', NULL, 1),
('198508022011012014', 'Muznah S.P', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//198508022011012014.jpg', NULL, 'employee', 'muznah@bps.go.id', 'muznah', '$2y$10$Orquo8E3lzEjmwr8ULlJ.umCCy0dO4xT1xfAKWm7ep1bM6wQmEASm', NULL, 1),
('198608252011012014', 'Murni S.Sos', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//198608252011012014.jpg', NULL, 'employee', 'murni@bps.go.id', 'murni', '$2y$10$4IJWq4m.tkKzLP9MUFjwg.tt9hiLVicXW7/zul3.WkcnG5EfPElqK', NULL, 1),
('198712152011012022', 'Rika Ari Wulandari S.Psi', '7200', '4', 'Penata Tk.I', 'III/d', '4', 'profil-picture//198712152011012022.jpg', NULL, 'employee', 'rikarie@bps.go.id', 'rikarie', '$2y$10$6TIlEIqgpPGu2ji6dD1nTuRdMA5OBt.KxKD6jDAQhYFrEX1gQcAVu', NULL, 1),
('199506092017012001', 'Annisa Nur Kusuma SST', '7200', '4', 'Penata Tk.I', 'III/b', '5', 'profil-picture//199506092017012001.jpg', NULL, 'employee', 'annisa.kusuma@bps.go.id', 'annisa.kusuma', '$2y$10$3u1Zr.N7uHnEsIHBGLBmH.1gAgaf3.VWfrKmWh0ZU7rUFYz0ZrSK2', NULL, 1),
('199607122022032011', 'L. Vennasa Virginia Saraswati S.E.', '7200', '4', 'Penata', 'III/c', '5', NULL, NULL, 'employee', 'vennasa@bps.go.id', 'vennasa', '$2y$10$hsb5yN2OTOvoTvKIFNVXvuhhb4xGLriH1FcViAHa6fSEbUTPmhDa2', NULL, 1),
('199704242019011001', 'Sunu Fakhriadi S.Tr.Stat.', '7200', '4', 'Penata', 'III/c', '5', 'profil-picture//199704242019011001.jpg', NULL, 'employee', 'sunufahri@bps.go.id', 'sunufahri', '$2y$10$YXhMkdEkYZ2u/./HcSHldOCWnurhBhao2w77NqTRuXZ9zAnZpLPB.', NULL, 1),
('200004062022011002', 'I Gede Angga Surya Andika A.Md.Kb.N.', '7200', '4', 'Penata', 'III/a', '5', NULL, NULL, 'employee', 'angga.surya@bps.go.id', 'angga.surya', '$2y$10$zFK0dYhBL39xFbeu.WMEnuInkAGghh2JuEXU5p6vJusS1YJZ9vRCG', NULL, 1),
('999060800', 'Kuma', '7200', '6', 'Pengawas', 'III a', '4', 'profil-picture//999060800.jpg', NULL, 'admin2', 'naflah@bsp.go.id', 'naflah99', '$2y$10$B2ZiFhBkm6kjee6ahASZm.1pPqFQdzbOn/s0dNEjYGySArLOWxlVq', NULL, 1),
('999060804', 'Naflah Ariqah', '7200', '2', 'Pranata komputer ahli pertama', 'III/a', '5', 'profil-picture//999060804.jpg', '085219860321', 'admin1', 'naflahmooo@gmail.com', 'naflariqa', '$2y$10$HXClZlzbdUmUHRdbNEZBaegVBvVuqn1HGLDjEMZd2dgzTjpsr3VwC', NULL, 1),
('999060805', 'Neptunian', '7200', '5', 'Magang', 'III/a', '3', 'profil-picture//999060805.jpg', '0812121212', 'admin3', 'neptunian@gmail.com', 'nept', '$2y$10$ILqWGq8PTcM4ScIjafgExeWCtZupSfObEnzqfcD3yO/fNPHHH/VKm', NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_ruangan`
--

CREATE TABLE `master_ruangan` (
  `KodeRuangan` varchar(4) NOT NULL,
  `Ruangan` varchar(255) NOT NULL,
  `KodeFungsi` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_ruangan`
--

INSERT INTO `master_ruangan` (`KodeRuangan`, `Ruangan`, `KodeFungsi`) VALUES
('1', 'Fungsi Neraca', '8'),
('10', 'Aula', NULL),
('11', 'Pelataran Parkir', NULL),
('12', 'Gudang', NULL),
('2', 'Fungsi Sosial', '7'),
('3', 'Fungsi Distribusi', '6'),
('4', 'Fungsi IPDS', '5'),
('5', 'Fungsi Produksi', '2'),
('6', 'Bagian Umum', '3'),
('7', 'Bagian Tata Usaha', '4'),
('8', 'Kesekretariatan', NULL),
('9', 'Pelayanan Statistik Terpadu', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2021_11_16_015749_create_inventories_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengadaan`
--

CREATE TABLE `pengadaan` (
  `ID` int(10) NOT NULL,
  `Supplier` varchar(100) NOT NULL,
  `ContSupplier` varchar(100) NOT NULL,
  `TanggalPengadaan` date NOT NULL,
  `Jumlah` int(10) NOT NULL,
  `Satuan` varchar(50) NOT NULL,
  `Harga` varchar(255) NOT NULL,
  `Nama` varchar(255) NOT NULL,
  `KodeKategori` int(10) NOT NULL,
  `KodeSubKategori` varchar(5) NOT NULL,
  `JumlahIn` int(11) DEFAULT NULL,
  `HargaSatuan` varchar(255) NOT NULL,
  `KodeFungsi` varchar(4) NOT NULL,
  `KodeWilayah` varchar(4) NOT NULL,
  `latarBelakang` longtext NOT NULL,
  `maksud` text NOT NULL,
  `tujuan` text NOT NULL,
  `IdSpekDevice` int(10) DEFAULT NULL,
  `IdSpekKendaraan` int(10) DEFAULT NULL,
  `IdSpekFurniture` int(10) DEFAULT NULL,
  `Catatan` varchar(255) DEFAULT NULL,
  `KodeBarang` int(10) DEFAULT NULL,
  `Surat` varchar(255) DEFAULT NULL,
  `SuratTtd` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pengadaan`
--

INSERT INTO `pengadaan` (`ID`, `Supplier`, `ContSupplier`, `TanggalPengadaan`, `Jumlah`, `Satuan`, `Harga`, `Nama`, `KodeKategori`, `KodeSubKategori`, `JumlahIn`, `HargaSatuan`, `KodeFungsi`, `KodeWilayah`, `latarBelakang`, `maksud`, `tujuan`, `IdSpekDevice`, `IdSpekKendaraan`, `IdSpekFurniture`, `Catatan`, `KodeBarang`, `Surat`, `SuratTtd`) VALUES
(57, 'Epson Palu', '085219860321', '2022-01-19', 3, 'unit', '108.000.000', 'PERMINTAAN PENGADAAN PERSONAL COMPUTER (PC) BPS Kabupaten Donggala', 1, '1004', 2, '36.000.000', '5', '7200', 'tesss', 'tesss', 'tesss', NULL, NULL, NULL, NULL, NULL, 'suratpdf/57-pengadaan.pdf', NULL),
(88, 'Tokped', 'Tokped@gmail.com', '2022-04-18', 10, 'rim', '250.000', 'Pengadaan Kertas A4', 6, '6001', 0, '50.000', '3', '7200', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc semper rhoncus risus, a efficitur sapien pretium vel. Nunc efficitur bibendum ipsum quis eleifend. Nullam faucibus lorem quis imperdiet rhoncus. Donec posuere risus quis massa ultricies vehicula. Nullam vitae egestas massa. Etiam scelerisque rhoncus posuere. Vivamus venenatis mattis dictum.\r\n\r\nEtiam at commodo mauris, et mattis turpis. Proin feugiat enim justo, vitae tincidunt neque tempor at. Pellentesque tincidunt nulla vitae elit aliquam ultrices. Phasellus ullamcorper fermentum mi, ut sollicitudin lacus facilisis ut. Etiam commodo odio eu lacus viverra blandit. Donec urna lectus, scelerisque ac ex varius, rutrum pellentesque lectus. Pellentesque vel egestas leo, non sodales orci. Proin ullamcorper condimentum turpis. Aenean ullamcorper aliquet purus eget mattis. Integer sed fringilla orci. Praesent in neque ac purus suscipit malesuada.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc semper rhoncus risus, a efficitur sapien pretium vel. Nunc efficitur bibendum ipsum quis eleifend. Nullam faucibus lorem quis imperdiet rhoncus. Donec posuere risus quis massa ultricies vehicula. Nullam vitae egestas massa. Etiam scelerisque rhoncus posuere. Vivamus venenatis mattis dictum.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc semper rhoncus risus, a efficitur sapien pretium vel. Nunc efficitur bibendum ipsum quis eleifend. Nullam faucibus lorem quis imperdiet rhoncus. Donec posuere risus quis massa ultricies vehicula. Nullam vitae egestas massa. Etiam scelerisque rhoncus posuere. Vivamus venenatis mattis dictum.', NULL, NULL, NULL, NULL, 60, 'suratpdf/88-pengadaan.pdf', NULL),
(89, 'Tokopedia', '081212411212', '2022-08-31', 4, 'unit', '20.000.000', 'Pengadaan Laptop Pegawai', 1, '1001', 1, '5.000.000', '5', '7200', 'Disruption Era mengharuskan setiap elemen dalam suatu sistem untuk melakukan transformasi. Transformasi diperlukan untuk meningkat efektifitas dan efisiensi dalam melakukan suatu proses dan peningkatan kinerja. Transformasi teknologi menjadi leading innovation dalam menghadapi disruption era, dimana setiap kegiatan dapat dilakukan secara fleksible baik secara tempat maupun waktu dengan hasil yang optimal. Untuk mendukung transformasi teknologi dalam mendukung kegiatan perkantoran, diperlukan sistem terintegrasi dan aplikasi penunjang. Selain itu dukungan sarana dan prasarana sangat penting dalam mewujudkan efektifitas dan efisiensi kinerja. Dengan cepat nya perubahan teknologi dibutuhkan penyesuian sarana dan prasarana, salah satu nya perangkat yang dibutuhkan adalah Personal Computer (PC) dengan spesifikasi mumpuni yang dapat digunakan untuk pengembangan aplikasi, designing dan rendering video, design graphis serta multimedia high tech. Dengan era multimedia dan sosial media publisitas dan penyebaran informasi tidak terlepas pemanfaatan video dan infografis, Badan Pusat Statistik perlu melakukan tranformasi mewujudkan lembaga penyedia data yang informatif, sehingga penyampaian data dan informasi lebih mudah tersampaikan ke masyarakat dan konsumen data. Peran PC dengan speksifikasi mumpuni dalam kegiatan perkantoran sangat penting terutama untuk peningkatan kinerja pegawai, rancangan publisitas, pengelolaan dan pengolahan data dan informasi. Untuk itu dibutuhkan perangkat yang mutakhir dengan spesifikasi yang dapat menyesuaikan kebutuhan terkini untuk mendukung kegiatan perkantoran.', 'Maksud dari kegiatan pengadaan ini secara umum adalah untuk memudahkan kerja pegawai dalam proses pengelolaan data dan informasi, publisitas, perancagan video dan infografis sehingga dapat meningkatkan kinerja pegawai di lingkungan badan pusat statistik provinsi Sulawesi Tengah.', 'Tujuan kegiatan pengadaan scanner pada lingkungan kantor BPS Provinsi Sulawesi Tengah utamanya meningkatkan kinerja pegawai.\r\na. Indikator Keluaran\r\nKeluaran dari kegiatan perkantoran ini adalah tersedianya sejumlah Personal Computer (PC) bagi fungsi atau bagian di BPS Provinsi Sulawesi Tengah.\r\nb. Keluaran\r\nKeluaran (output) dari kegiatan pengadaan Personal Computer (PC) kantor adalah meningkatnya kualitas dan kuantitas kinerja pegawai BPS Provinsi Sulawesi Tengah.', NULL, NULL, NULL, NULL, NULL, 'suratpdf/89-pengadaan.pdf', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `spek_device`
--

CREATE TABLE `spek_device` (
  `ID` int(10) NOT NULL,
  `NamaProduk` varchar(255) DEFAULT NULL,
  `Processor` varchar(255) DEFAULT NULL,
  `RAM` varchar(255) DEFAULT NULL,
  `Hardisk` varchar(255) DEFAULT NULL,
  `GraphicsIntegrated` varchar(255) DEFAULT NULL,
  `UkuranLayar` varchar(255) DEFAULT NULL,
  `SSD` varchar(255) DEFAULT NULL,
  `OS` varchar(255) DEFAULT NULL,
  `LAN` varchar(255) DEFAULT NULL,
  `WifiBluetooth` varchar(255) DEFAULT NULL,
  `Resolution` varchar(255) DEFAULT NULL,
  `PrintSpeed` varchar(255) DEFAULT NULL,
  `PrintColor` varchar(255) DEFAULT NULL,
  `Wireless` varchar(255) DEFAULT NULL,
  `MaxPrint` varchar(255) DEFAULT NULL,
  `PageOut` varchar(255) DEFAULT NULL,
  `Connectivity` varchar(255) DEFAULT NULL,
  `Duplex` varchar(255) DEFAULT NULL,
  `Durability` varchar(255) DEFAULT NULL,
  `Watt` varchar(255) DEFAULT NULL,
  `Merk` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `spek_device`
--

INSERT INTO `spek_device` (`ID`, `NamaProduk`, `Processor`, `RAM`, `Hardisk`, `GraphicsIntegrated`, `UkuranLayar`, `SSD`, `OS`, `LAN`, `WifiBluetooth`, `Resolution`, `PrintSpeed`, `PrintColor`, `Wireless`, `MaxPrint`, `PageOut`, `Connectivity`, `Duplex`, `Durability`, `Watt`, `Merk`) VALUES
(1, 'lala234', 'Intel 8th', '16 GB', '1TB', 'VGA', '14 inch', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '', NULL, NULL, 'Samsung'),
(2, 'HP Pro 3331', 'Intel H61', '16 GB', '1TB', 'Intel HD graphics', '15.08 x 6.82 in', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '', NULL, NULL, 'HP'),
(3, 'lala234', 'Intel 8th', '16 GB', '1TB', 'VGA', '14 inch', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '', NULL, NULL, 'Samsung'),
(4, NULL, '540 MHz', NULL, '192 MB, expandable to 448 MB via one open DDR2 DIMM slot', NULL, NULL, NULL, NULL, NULL, NULL, 'HP ImageREt 3600; Up to 600 x 600 dpi', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', '1 Hi-Speed USB 2.0, built-in Fast Ethernet 10/100 Base-T network port', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'HP'),
(5, NULL, NULL, '16GB DDR4', NULL, 'NVIDIA GeForce RTX3050Ti 4GB', NULL, '512 GB SSD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, NULL, NULL, '16GB DDR4', NULL, 'NVIDIA GeForce RTX3050Ti 4GB', NULL, '512 GB SSD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, NULL, NULL, '16GB DDR4', NULL, 'NVIDIA GeForce RTX3050Ti 4GB', NULL, '512 GB SSD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, NULL, 'tes', 'tes', 'tes', 'tes', 'tes', 'tes', 'tes', 'tes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, NULL, NULL, NULL, NULL, NULL, 'LCD Panel 0.59 inch with C2 Fine', NULL, 'RGB liquid crystal shutter projection system', 'Wireless and In-built', NULL, 'Full HD 1080p, 1920 x 1080, 16:9', NULL, NULL, NULL, NULL, NULL, 'Type A', NULL, NULL, '295 Watt', 'Fujitsu'),
(11, NULL, 'Inten Core i5 8th Gen', '16 GB', '1 TB', 'NVIDIA GeForce', '14\"', '512 GB', 'Windows 10 Pro', 'Tidak ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(12, NULL, 'Inten Core i5 8th Gen', '16 GB', '1 TB', 'NVIDIA GeForce', '14\"', '512 GB', 'Windows 10 Pro', 'Tidak ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(13, NULL, 'Inten Core i5 8th Gen', '16 GB', '1 TB', 'NVIDIA GeForce', '14\"', '512 GB', 'Windows 10 Pro', 'Tidak ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(14, NULL, NULL, NULL, NULL, NULL, 'LCD Panel 0.59 inch with C2 Fine', NULL, 'RGB liquid crystal shutter projection system', 'Wireless and In-built', NULL, 'Full HD 1080p, 1920 x 1080, 16:9', NULL, NULL, NULL, NULL, NULL, 'Type A', NULL, NULL, '295 Watt', 'Fujitsu'),
(15, NULL, '540 MHz', NULL, '192 MB, expandable to 448 MB via one open DDR2 DIMM slot', NULL, NULL, NULL, NULL, NULL, NULL, 'HP ImageREt 3600; Up to 600 x 600 dpi', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and cream', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', '1 Hi-Speed USB 2.0, built-in Fast Ethernet 10/100 Base-T network port', 'Automatic', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'HP'),
(16, NULL, '540 MHz', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'good', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(17, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'good', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(18, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type A', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(19, NULL, 'Intel H61', NULL, '192 MB, expandable to 448 MB via one open DDR2 DIMM slot', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(20, NULL, 'Intel H61', NULL, '192 MB, expandable to 448 MB via one open DDR2 DIMM slot', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(21, NULL, 'Intel H61', NULL, '192 MB, expandable to 448 MB via one open DDR2 DIMM slot', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(22, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(23, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(24, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'good', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(25, NULL, 'Intel H61', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(26, NULL, '540 MHz', NULL, '1TB', NULL, NULL, NULL, NULL, NULL, NULL, 'Excellent', 'Up to 20 ppm, letter/A4 and black-and-white/color', 'cyan, magenta, and yellow', NULL, NULL, 'Black-and-white: as fast as 14.5 seconds, letter (as fast as 16 seconds, A4); Color: as fast as 15.5 seconds, letter (as fast as 17 seconds, A4)', 'USB type C', 'Manual', 'Recommended monthly page volume: 1,500 to 5,000 pages;8 Duty cycle: up to 75,000 pages', NULL, 'Epson'),
(27, NULL, '10th Generation Intel® Core™ i7 processor', '16GB DDR4', '1 TB', 'Intel HD graphics', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(28, NULL, '10th Generation Intel® Core™ i7 processor', '16GB DDR4', '1 TB', 'Intel HD graphics', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(29, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'Intel HD graphics', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(30, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'Intel HD graphics', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(31, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'Intel HD graphics', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(32, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(33, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(34, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(35, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(36, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer'),
(37, NULL, '10th Generation Intel® Core™ i7 processor', '8 GB', '1 TB', 'NVIDIA GeForce', '21.5\" diagonal FHD IPS widescreen LCD anti-glare WLED-backlit (1920 x 1080)', '512 GB SSD', 'Windows 10 Home 64', 'Gigabit LAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Acer');

-- --------------------------------------------------------

--
-- Struktur dari tabel `spek_furniture`
--

CREATE TABLE `spek_furniture` (
  `ID` int(10) NOT NULL,
  `NamaProduk` varchar(255) NOT NULL,
  `BahanBaku` varchar(255) NOT NULL,
  `JumlahStok` int(10) DEFAULT NULL,
  `Merk` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `spek_furniture`
--

INSERT INTO `spek_furniture` (`ID`, `NamaProduk`, `BahanBaku`, `JumlahStok`, `Merk`) VALUES
(1, 'Kursi bantal last', 'Kayu', 0, 'IKEA'),
(2, 'Kursi Workspace', 'Plastik dan kapas', NULL, 'Aces'),
(3, 'Kursi Workspace (New)', 'Plastik dan kapas', NULL, 'Aces');

-- --------------------------------------------------------

--
-- Struktur dari tabel `spek_kendaraan`
--

CREATE TABLE `spek_kendaraan` (
  `ID` int(10) NOT NULL,
  `NamaProduk` varchar(255) NOT NULL,
  `Jenis` varchar(255) NOT NULL,
  `BahanBakar` varchar(255) NOT NULL,
  `Merk` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `spek_kendaraan`
--

INSERT INTO `spek_kendaraan` (`ID`, `NamaProduk`, `Jenis`, `BahanBakar`, `Merk`) VALUES
(1, 'Vario 234', 'matic', 'bensin', 'honda'),
(2, 'Terios X1', 'Manual', 'Bensin', 'Terios'),
(3, 'Terios X1 (New)', 'Matic', 'Bensin', 'Terios');

-- --------------------------------------------------------

--
-- Struktur dari tabel `spesifikasi`
--

CREATE TABLE `spesifikasi` (
  `ID` int(11) NOT NULL,
  `IdPengadaan` int(10) NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `Spek` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `spesifikasi`
--

INSERT INTO `spesifikasi` (`ID`, `IdPengadaan`, `Nama`, `Spek`) VALUES
(174, 57, 'Processer', 'Intel 5'),
(175, 57, 'Tes', '12345'),
(176, 57, 'RAM', '8GB'),
(177, 89, 'Processor', 'Intel core i7 8th gen'),
(178, 89, 'RAM', '8 GB'),
(179, 89, 'Memory', '1 TB');

-- --------------------------------------------------------

--
-- Struktur dari tabel `subkategori_barang`
--

CREATE TABLE `subkategori_barang` (
  `KodeSubKategori` varchar(5) NOT NULL,
  `SubKategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `subkategori_barang`
--

INSERT INTO `subkategori_barang` (`KodeSubKategori`, `SubKategori`) VALUES
('10001', 'Lainnya'),
('1001', 'Laptop'),
('1002', 'Printer'),
('1003', 'Projector'),
('1004', 'Scanner'),
('1005', 'PC'),
('1006', 'Tablet PC'),
('1007', 'Lainnya'),
('2001', 'Sistem operasi'),
('2002', 'Pengolah angka'),
('2003', 'Pengolah kata'),
('2004', 'Desain grafis'),
('2005', 'Antivirus'),
('2006', 'Lainnya'),
('3001', 'Televisi'),
('3002', 'Kamera'),
('3003', 'Water Dispenser'),
('3004', 'Telepon'),
('3005', 'Air Conditioner (AC)'),
('3006', 'Speaker'),
('3007', 'Lainnya'),
('4001', 'Kursi'),
('4002', 'Meja'),
('4003', 'Lemari'),
('4004', 'Lainnya'),
('5001', 'Mobil'),
('5002', 'Motor'),
('6001', 'Kertas'),
('6002', 'Tinta'),
('6003', 'Box file'),
('6004', 'Pembolong kertas'),
('6005', 'Buku'),
('6006', 'Pulpen'),
('6007', 'Pensil'),
('6008', 'Amplop'),
('6009', 'Map'),
('6010', 'Label'),
('6011', 'Klip'),
('6012', 'Lem'),
('6013', 'Staplar/jegrekan'),
('6014', 'Isi Staplar/jegrekan'),
('6015', 'Sticky Note'),
('6016', 'Penghapus'),
('6017', 'Lainnya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `ID` int(10) NOT NULL,
  `Supplier` varchar(255) NOT NULL,
  `NoHP` varchar(14) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`ID`, `Supplier`, `NoHP`, `Email`) VALUES
(1, 'samsung', '009', 'nnn'),
(2, 'Ikea', '0812121212', 'ikea@gmai.com'),
(3, 'Honda Palu', '0812121212', 'honda@stis.ac.id'),
(4, 'HP', '00', 'hp@gmail.com'),
(5, 'Acer Jakarta', '0812121212', 'acer@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `temporary_files`
--

CREATE TABLE `temporary_files` (
  `ID` int(11) NOT NULL,
  `Dir` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_kebutuhan`
--

CREATE TABLE `transaksi_kebutuhan` (
  `ID` int(10) NOT NULL,
  `NIP` varchar(18) NOT NULL,
  `KodeKategori` int(10) NOT NULL,
  `KodeSubKategori` varchar(4) NOT NULL,
  `KodeFungsi` varchar(4) NOT NULL,
  `Alasan` varchar(255) NOT NULL,
  `CatatanBarang` varchar(255) DEFAULT NULL,
  `Status` int(10) NOT NULL,
  `Dokumen` varchar(255) DEFAULT NULL,
  `CreatedAt` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_kebutuhan`
--

INSERT INTO `transaksi_kebutuhan` (`ID`, `NIP`, `KodeKategori`, `KodeSubKategori`, `KodeFungsi`, `Alasan`, `CatatanBarang`, `Status`, `Dokumen`, `CreatedAt`) VALUES
(6, '999060800', 1, '1005', '5', 'tes', 'tes', 3, NULL, '2022-04-21'),
(7, '999060800', 4, '4001', '8', 'tes', NULL, 1, 'need-dokumen//-permintaan.pdf', '2022-04-21'),
(9, '999060804', 6, '6006', '6', 'barang kosong', 'Pulpen gel 1 box', 1, NULL, '2022-09-09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_keluhan`
--

CREATE TABLE `transaksi_keluhan` (
  `ID` int(10) NOT NULL,
  `KodeBarang` int(10) NOT NULL,
  `NIP` varchar(18) DEFAULT NULL,
  `Keluhan` varchar(255) NOT NULL,
  `Status` int(1) NOT NULL,
  `CreatedAt` date NOT NULL,
  `UpdateAt` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_keluhan`
--

INSERT INTO `transaksi_keluhan` (`ID`, `KodeBarang`, `NIP`, `Keluhan`, `Status`, `CreatedAt`, `UpdateAt`) VALUES
(20, 62, '999060800', 'rusak', 3, '2022-04-21', '2022-04-21'),
(22, 64, '198301292007011001', 'Mati', 3, '2022-04-28', '2022-04-28'),
(25, 62, '198301292007011001', 'entah', 3, '2022-04-28', '2022-04-28'),
(27, 65, '999060804', 'Tidak bisa menyala', 3, '2022-09-09', '2022-09-27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_pemeliharaan`
--

CREATE TABLE `transaksi_pemeliharaan` (
  `ID` int(10) NOT NULL,
  `KodeBarang` int(10) NOT NULL,
  `IdKeluhan` int(10) DEFAULT NULL,
  `TanggalMulai` date NOT NULL,
  `TanggalSelesai` date DEFAULT NULL,
  `Harga` varchar(255) DEFAULT NULL,
  `CatatanPemeliharaan` varchar(255) DEFAULT NULL,
  `TempatPemeliharaan` varchar(255) DEFAULT NULL,
  `Nota` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_pemeliharaan`
--

INSERT INTO `transaksi_pemeliharaan` (`ID`, `KodeBarang`, `IdKeluhan`, `TanggalMulai`, `TanggalSelesai`, `Harga`, `CatatanPemeliharaan`, `TempatPemeliharaan`, `Nota`) VALUES
(10, 62, 20, '2022-04-19', '2022-04-21', '40.000', 'rusak layar', 'kantor', ''),
(12, 62, 25, '2022-04-26', '2022-04-29', '50.000', NULL, 'Kantor', 'main-nota//12_pemeliharaan_nota.pdf'),
(13, 64, NULL, '2022-08-15', NULL, NULL, NULL, 'dimana', ''),
(14, 65, 27, '2022-09-08', '2022-09-27', '50.000', 'Retak', 'Kantor', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_pemindahan`
--

CREATE TABLE `transaksi_pemindahan` (
  `ID` int(10) NOT NULL,
  `KodeBarang` int(10) NOT NULL,
  `PemilikSebelumnya` varchar(18) DEFAULT NULL,
  `PemilikBaru` varchar(18) DEFAULT NULL,
  `Tahun` varchar(4) DEFAULT NULL,
  `NomorSurat` int(11) NOT NULL,
  `SuratBast` varchar(255) DEFAULT NULL,
  `SuratBastTtd` varchar(255) DEFAULT NULL,
  `CreatedAt` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_pemindahan`
--

INSERT INTO `transaksi_pemindahan` (`ID`, `KodeBarang`, `PemilikSebelumnya`, `PemilikBaru`, `Tahun`, `NomorSurat`, `SuratBast`, `SuratBastTtd`, `CreatedAt`) VALUES
(28, 62, NULL, '999060804', '2022', 0, 'surat-bast/3-62-2022-BAST.pdf', NULL, '2022-04-21'),
(29, 62, '999060804', NULL, '2022', 4, 'surat-bast/4-62-2022-BAST.pdf', NULL, '2022-04-21'),
(30, 62, NULL, '999060805', '2022', 5, 'surat-bast/5-62-2022-BAST.pdf', NULL, '2022-04-21'),
(31, 62, '999060805', NULL, '2022', 6, 'surat-bast/6-62-2022-BAST.pdf', NULL, '2022-04-21'),
(32, 64, NULL, '198301292007011001', '2022', 6, 'surat-bast/6-64-2022-BAST.pdf', 'surat-bast//6-64-2022-BAST-Ttd.pdf', '2022-04-27'),
(33, 65, NULL, '999060805', '2022', 0, 'surat-bast/7-65-2022-BAST.pdf', NULL, '2022-09-09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_stock`
--

CREATE TABLE `transaksi_stock` (
  `ID` int(11) NOT NULL,
  `KodeBarang` int(10) NOT NULL,
  `IdPengadaan` int(10) DEFAULT NULL,
  `KodeFungsi` varchar(4) DEFAULT NULL,
  `Penerima` varchar(18) DEFAULT NULL,
  `CREATED_AT` date NOT NULL,
  `UPDATED_AT` date NOT NULL,
  `Tipe` varchar(1) NOT NULL,
  `Jumlah` int(11) NOT NULL,
  `StockAkhir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_stock`
--

INSERT INTO `transaksi_stock` (`ID`, `KodeBarang`, `IdPengadaan`, `KodeFungsi`, `Penerima`, `CREATED_AT`, `UPDATED_AT`, `Tipe`, `Jumlah`, `StockAkhir`) VALUES
(2, 60, 88, NULL, NULL, '2022-04-18', '2022-09-27', 'I', 10, 5),
(3, 60, NULL, '2', '999060804', '2022-04-20', '2022-04-20', 'O', 1, 4),
(4, 60, NULL, NULL, NULL, '2022-04-20', '2022-04-20', 'L', 2, 2),
(5, 60, NULL, '5', '999060805', '2022-04-21', '2022-04-21', 'O', 1, 1),
(8, 60, NULL, '7', '197804052000121001', '2022-04-27', '2022-04-27', 'O', 1, 0),
(9, 60, NULL, '2', '999060804', '2022-09-27', '2022-09-27', 'O', 1, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `uat_pc`
--

CREATE TABLE `uat_pc` (
  `ID` int(10) NOT NULL,
  `IdPengadaan` int(10) NOT NULL,
  `KabelPower` int(10) DEFAULT NULL,
  `OS` int(10) DEFAULT NULL,
  `BukuGaransi` varchar(255) DEFAULT NULL,
  `BukuPanduan` varchar(255) DEFAULT NULL,
  `Processor` varchar(255) DEFAULT NULL,
  `Storage` varchar(255) DEFAULT NULL,
  `SoundSystem` varchar(255) DEFAULT NULL,
  `PowerSupply` varchar(255) DEFAULT NULL,
  `ScreenSize` varchar(255) DEFAULT NULL,
  `PaperHandling` varchar(255) DEFAULT NULL,
  `JumlahKartrid` varchar(255) DEFAULT NULL,
  `Fitur` varchar(255) DEFAULT NULL,
  `Memory` varchar(255) DEFAULT NULL,
  `Graphics` varchar(255) DEFAULT NULL,
  `Usb` varchar(255) DEFAULT NULL,
  `microphone` varchar(255) DEFAULT NULL,
  `WebCam` varchar(255) DEFAULT NULL,
  `Kelengkapan` tinyint(1) NOT NULL,
  `Performance` tinyint(1) NOT NULL,
  `Spesifikasi` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `uat_printer`
--

CREATE TABLE `uat_printer` (
  `ID` int(10) NOT NULL,
  `IdPengadaan` int(10) NOT NULL,
  `KabelPower` varchar(255) DEFAULT NULL,
  `KabelUSB` varchar(255) DEFAULT NULL,
  `BukuGaransi` varchar(255) DEFAULT NULL,
  `BukuPanduan` varchar(255) DEFAULT NULL,
  `CdDriver` varchar(255) DEFAULT NULL,
  `TingkatKebisingan` varchar(255) DEFAULT NULL,
  `PrintSpeed` varchar(255) DEFAULT NULL,
  `TipePrinter` varchar(255) DEFAULT NULL,
  `ResolusiPrint` varchar(255) DEFAULT NULL,
  `PaperHandling` varchar(255) DEFAULT NULL,
  `JumlahKartrid` varchar(255) DEFAULT NULL,
  `Fitur` varchar(255) DEFAULT NULL,
  `Kelengkapan` tinyint(1) NOT NULL,
  `Performance` tinyint(1) NOT NULL,
  `Spesifikasi` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `used_invent`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `used_invent` (
`KodeSubKategori` varchar(5)
,`SubKategori` varchar(255)
,`terpakai` decimal(22,0)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `Username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `Username`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Naflah Ariqah', 'naflahmooo@gmail.com', NULL, 'naflariqa', '$2y$10$5JEhYamGw6DWgWvpU4jURewio9OH2h7tseNXPSoD88YEorvSAhAsq', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur untuk view `used_invent`
--
DROP TABLE IF EXISTS `used_invent`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `used_invent`  AS SELECT `a`.`KodeSubKategori` AS `KodeSubKategori`, `b`.`SubKategori` AS `SubKategori`, sum(case when `a`.`PemilikSekarang` is not null and `a`.`KodeRuangan` <> 12 then 1 else 0 end) AS `terpakai`, count(`a`.`KodeBarang`) AS `jumlah` FROM (`bps_smart_inventory`.`master_barang` `a` left join `bps_smart_inventory`.`subkategori_barang` `b` on(`b`.`KodeSubKategori` = `a`.`KodeSubKategori`)) GROUP BY `a`.`KodeSubKategori` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`Username`),
  ADD KEY `fkadmins1` (`NIP`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`KodeKategori`);

--
-- Indeks untuk tabel `master_barang`
--
ALTER TABLE `master_barang`
  ADD PRIMARY KEY (`KodeBarang`),
  ADD KEY `FKMaster_Bar91460` (`KodeKategori`),
  ADD KEY `FKMaster_Bar766610` (`PemilikSekarang`),
  ADD KEY `FKMaster_Bar655762` (`IdPengadaan`),
  ADD KEY `FKMaster_Bar50884` (`IdSpekDevice`),
  ADD KEY `FKMaster_Bar397923` (`IdSpekKendaraan`),
  ADD KEY `FKMaster_Bar753825` (`IdSpekFurniture`),
  ADD KEY `FKMaster_Bar798583` (`KodeRuangan`),
  ADD KEY `FKMaster_Bar231012` (`KodeSubKategori`);

--
-- Indeks untuk tabel `master_fungsi`
--
ALTER TABLE `master_fungsi`
  ADD PRIMARY KEY (`KodeFungsi`);

--
-- Indeks untuk tabel `master_jabatan`
--
ALTER TABLE `master_jabatan`
  ADD PRIMARY KEY (`KodeJabatan`);

--
-- Indeks untuk tabel `master_kantor`
--
ALTER TABLE `master_kantor`
  ADD PRIMARY KEY (`KodeWilayah`);

--
-- Indeks untuk tabel `master_pegawai`
--
ALTER TABLE `master_pegawai`
  ADD PRIMARY KEY (`NIP`),
  ADD UNIQUE KEY `username` (`Username`),
  ADD KEY `FKMaster_Peg975437` (`KodeJabatan`),
  ADD KEY `FKMaster_Peg825973` (`KodeFungsi`),
  ADD KEY `FKMaster_Peg975438` (`KodeWilayah`);

--
-- Indeks untuk tabel `master_ruangan`
--
ALTER TABLE `master_ruangan`
  ADD PRIMARY KEY (`KodeRuangan`),
  ADD KEY `sinven_ruangan` (`KodeFungsi`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `pengadaan`
--
ALTER TABLE `pengadaan`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKPengadaan393215` (`KodeKategori`),
  ADD KEY `FKPengadaan393216` (`IdSpekDevice`),
  ADD KEY `FKPengadaan393217` (`IdSpekFurniture`),
  ADD KEY `FKPengadaan393218` (`IdSpekKendaraan`),
  ADD KEY `FKPengadaan393220` (`KodeFungsi`),
  ADD KEY `FKPengadaan393221` (`KodeWilayah`),
  ADD KEY `FKPengadaan393219` (`KodeSubKategori`),
  ADD KEY `FKPengadaan393222` (`KodeBarang`);

--
-- Indeks untuk tabel `spek_device`
--
ALTER TABLE `spek_device`
  ADD PRIMARY KEY (`ID`);

--
-- Indeks untuk tabel `spek_furniture`
--
ALTER TABLE `spek_furniture`
  ADD PRIMARY KEY (`ID`);

--
-- Indeks untuk tabel `spek_kendaraan`
--
ALTER TABLE `spek_kendaraan`
  ADD PRIMARY KEY (`ID`);

--
-- Indeks untuk tabel `spesifikasi`
--
ALTER TABLE `spesifikasi`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `sinven_spesifikasi` (`IdPengadaan`);

--
-- Indeks untuk tabel `subkategori_barang`
--
ALTER TABLE `subkategori_barang`
  ADD PRIMARY KEY (`KodeSubKategori`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`ID`);

--
-- Indeks untuk tabel `temporary_files`
--
ALTER TABLE `temporary_files`
  ADD PRIMARY KEY (`ID`);

--
-- Indeks untuk tabel `transaksi_kebutuhan`
--
ALTER TABLE `transaksi_kebutuhan`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKTransaksi_221892` (`KodeKategori`),
  ADD KEY `FKTransaksi_221893` (`NIP`),
  ADD KEY `FKTransaksi_221895` (`KodeFungsi`),
  ADD KEY `FKTransaksi_221894` (`KodeSubKategori`);

--
-- Indeks untuk tabel `transaksi_keluhan`
--
ALTER TABLE `transaksi_keluhan`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKTransaksi_352216` (`KodeBarang`),
  ADD KEY `FKTransaksi_352217` (`NIP`);

--
-- Indeks untuk tabel `transaksi_pemeliharaan`
--
ALTER TABLE `transaksi_pemeliharaan`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKTransaksi_615669` (`IdKeluhan`),
  ADD KEY `FKTransaksi_615670` (`KodeBarang`);

--
-- Indeks untuk tabel `transaksi_pemindahan`
--
ALTER TABLE `transaksi_pemindahan`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKTransaksi_716705` (`KodeBarang`),
  ADD KEY `FKTransaksi_446905` (`PemilikSebelumnya`),
  ADD KEY `FKTransaksi_716706` (`PemilikBaru`);

--
-- Indeks untuk tabel `transaksi_stock`
--
ALTER TABLE `transaksi_stock`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKtransaksi_stock1` (`IdPengadaan`),
  ADD KEY `FKtransaksi_stock2` (`KodeFungsi`),
  ADD KEY `FKtransaksi_stock3` (`Penerima`),
  ADD KEY `FKtransaksi_stock4` (`KodeBarang`);

--
-- Indeks untuk tabel `uat_pc`
--
ALTER TABLE `uat_pc`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKUat_Pc602985` (`IdPengadaan`);

--
-- Indeks untuk tabel `uat_printer`
--
ALTER TABLE `uat_printer`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FKUat_Printe645789` (`IdPengadaan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  MODIFY `KodeKategori` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `master_barang`
--
ALTER TABLE `master_barang`
  MODIFY `KodeBarang` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengadaan`
--
ALTER TABLE `pengadaan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT untuk tabel `spek_device`
--
ALTER TABLE `spek_device`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `spek_furniture`
--
ALTER TABLE `spek_furniture`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `spek_kendaraan`
--
ALTER TABLE `spek_kendaraan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `spesifikasi`
--
ALTER TABLE `spesifikasi`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=180;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transaksi_kebutuhan`
--
ALTER TABLE `transaksi_kebutuhan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `transaksi_keluhan`
--
ALTER TABLE `transaksi_keluhan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `transaksi_pemeliharaan`
--
ALTER TABLE `transaksi_pemeliharaan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `transaksi_pemindahan`
--
ALTER TABLE `transaksi_pemindahan`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `transaksi_stock`
--
ALTER TABLE `transaksi_stock`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `uat_pc`
--
ALTER TABLE `uat_pc`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `uat_printer`
--
ALTER TABLE `uat_printer`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fkadmins1` FOREIGN KEY (`NIP`) REFERENCES `master_pegawai` (`NIP`);

--
-- Ketidakleluasaan untuk tabel `master_barang`
--
ALTER TABLE `master_barang`
  ADD CONSTRAINT `FKMaster_Bar231012` FOREIGN KEY (`KodeSubKategori`) REFERENCES `subkategori_barang` (`KodeSubKategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FKMaster_Bar397923` FOREIGN KEY (`IdSpekKendaraan`) REFERENCES `spek_kendaraan` (`ID`),
  ADD CONSTRAINT `FKMaster_Bar50884` FOREIGN KEY (`IdSpekDevice`) REFERENCES `spek_device` (`ID`),
  ADD CONSTRAINT `FKMaster_Bar655762` FOREIGN KEY (`IdPengadaan`) REFERENCES `pengadaan` (`ID`),
  ADD CONSTRAINT `FKMaster_Bar753825` FOREIGN KEY (`IdSpekFurniture`) REFERENCES `spek_furniture` (`ID`),
  ADD CONSTRAINT `FKMaster_Bar766610` FOREIGN KEY (`PemilikSekarang`) REFERENCES `master_pegawai` (`NIP`),
  ADD CONSTRAINT `FKMaster_Bar798583` FOREIGN KEY (`KodeRuangan`) REFERENCES `master_ruangan` (`KodeRuangan`),
  ADD CONSTRAINT `FKMaster_Bar91460` FOREIGN KEY (`KodeKategori`) REFERENCES `kategori_barang` (`KodeKategori`);

--
-- Ketidakleluasaan untuk tabel `master_pegawai`
--
ALTER TABLE `master_pegawai`
  ADD CONSTRAINT `FKMaster_Peg825973` FOREIGN KEY (`KodeFungsi`) REFERENCES `master_fungsi` (`KodeFungsi`),
  ADD CONSTRAINT `FKMaster_Peg975437` FOREIGN KEY (`KodeJabatan`) REFERENCES `master_jabatan` (`KodeJabatan`),
  ADD CONSTRAINT `FKMaster_Peg975438` FOREIGN KEY (`KodeWilayah`) REFERENCES `master_kantor` (`KodeWilayah`);

--
-- Ketidakleluasaan untuk tabel `master_ruangan`
--
ALTER TABLE `master_ruangan`
  ADD CONSTRAINT `sinven_ruangan` FOREIGN KEY (`KodeFungsi`) REFERENCES `master_fungsi` (`KodeFungsi`);

--
-- Ketidakleluasaan untuk tabel `pengadaan`
--
ALTER TABLE `pengadaan`
  ADD CONSTRAINT `FKPengadaan393215` FOREIGN KEY (`KodeKategori`) REFERENCES `kategori_barang` (`KodeKategori`),
  ADD CONSTRAINT `FKPengadaan393216` FOREIGN KEY (`IdSpekDevice`) REFERENCES `spek_device` (`ID`),
  ADD CONSTRAINT `FKPengadaan393217` FOREIGN KEY (`IdSpekFurniture`) REFERENCES `spek_furniture` (`ID`),
  ADD CONSTRAINT `FKPengadaan393218` FOREIGN KEY (`IdSpekKendaraan`) REFERENCES `spek_kendaraan` (`ID`),
  ADD CONSTRAINT `FKPengadaan393219` FOREIGN KEY (`KodeSubKategori`) REFERENCES `subkategori_barang` (`KodeSubKategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FKPengadaan393220` FOREIGN KEY (`KodeFungsi`) REFERENCES `master_fungsi` (`KodeFungsi`),
  ADD CONSTRAINT `FKPengadaan393221` FOREIGN KEY (`KodeWilayah`) REFERENCES `master_kantor` (`KodeWilayah`),
  ADD CONSTRAINT `FKPengadaan393222` FOREIGN KEY (`KodeBarang`) REFERENCES `master_barang` (`KodeBarang`);

--
-- Ketidakleluasaan untuk tabel `spesifikasi`
--
ALTER TABLE `spesifikasi`
  ADD CONSTRAINT `sinven_spesifikasi` FOREIGN KEY (`IdPengadaan`) REFERENCES `pengadaan` (`ID`);

--
-- Ketidakleluasaan untuk tabel `transaksi_kebutuhan`
--
ALTER TABLE `transaksi_kebutuhan`
  ADD CONSTRAINT `FKTransaksi_221892` FOREIGN KEY (`KodeKategori`) REFERENCES `kategori_barang` (`KodeKategori`),
  ADD CONSTRAINT `FKTransaksi_221893` FOREIGN KEY (`NIP`) REFERENCES `master_pegawai` (`NIP`),
  ADD CONSTRAINT `FKTransaksi_221894` FOREIGN KEY (`KodeSubKategori`) REFERENCES `subkategori_barang` (`KodeSubKategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FKTransaksi_221895` FOREIGN KEY (`KodeFungsi`) REFERENCES `master_fungsi` (`KodeFungsi`);

--
-- Ketidakleluasaan untuk tabel `transaksi_keluhan`
--
ALTER TABLE `transaksi_keluhan`
  ADD CONSTRAINT `FKTransaksi_352216` FOREIGN KEY (`KodeBarang`) REFERENCES `master_barang` (`KodeBarang`),
  ADD CONSTRAINT `FKTransaksi_352217` FOREIGN KEY (`NIP`) REFERENCES `master_pegawai` (`NIP`);

--
-- Ketidakleluasaan untuk tabel `transaksi_pemeliharaan`
--
ALTER TABLE `transaksi_pemeliharaan`
  ADD CONSTRAINT `FKTransaksi_615669` FOREIGN KEY (`IdKeluhan`) REFERENCES `transaksi_keluhan` (`ID`),
  ADD CONSTRAINT `FKTransaksi_615670` FOREIGN KEY (`KodeBarang`) REFERENCES `master_barang` (`KodeBarang`);

--
-- Ketidakleluasaan untuk tabel `transaksi_pemindahan`
--
ALTER TABLE `transaksi_pemindahan`
  ADD CONSTRAINT `FKTransaksi_446905` FOREIGN KEY (`PemilikSebelumnya`) REFERENCES `master_pegawai` (`NIP`),
  ADD CONSTRAINT `FKTransaksi_716705` FOREIGN KEY (`KodeBarang`) REFERENCES `master_barang` (`KodeBarang`),
  ADD CONSTRAINT `FKTransaksi_716706` FOREIGN KEY (`PemilikBaru`) REFERENCES `master_pegawai` (`NIP`);

--
-- Ketidakleluasaan untuk tabel `transaksi_stock`
--
ALTER TABLE `transaksi_stock`
  ADD CONSTRAINT `FKtransaksi_stock1` FOREIGN KEY (`IdPengadaan`) REFERENCES `pengadaan` (`ID`),
  ADD CONSTRAINT `FKtransaksi_stock2` FOREIGN KEY (`KodeFungsi`) REFERENCES `master_fungsi` (`KodeFungsi`),
  ADD CONSTRAINT `FKtransaksi_stock3` FOREIGN KEY (`Penerima`) REFERENCES `master_pegawai` (`NIP`),
  ADD CONSTRAINT `FKtransaksi_stock4` FOREIGN KEY (`KodeBarang`) REFERENCES `master_barang` (`KodeBarang`);

--
-- Ketidakleluasaan untuk tabel `uat_pc`
--
ALTER TABLE `uat_pc`
  ADD CONSTRAINT `FKUat_Pc602985` FOREIGN KEY (`IdPengadaan`) REFERENCES `pengadaan` (`ID`);

--
-- Ketidakleluasaan untuk tabel `uat_printer`
--
ALTER TABLE `uat_printer`
  ADD CONSTRAINT `FKUat_Printe645789` FOREIGN KEY (`IdPengadaan`) REFERENCES `pengadaan` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
