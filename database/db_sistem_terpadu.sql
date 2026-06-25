-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Bulan Mei 2026 pada 14.13
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sistem_terpadu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_cuti_logs`
--

CREATE TABLE `approval_cuti_logs` (
  `id` int(11) NOT NULL,
  `cuti_id` int(11) NOT NULL,
  `step_id` int(11) NOT NULL,
  `approver_user_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `catatan` text DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `approval_cuti_logs`
--

INSERT INTO `approval_cuti_logs` (`id`, `cuti_id`, `step_id`, `approver_user_id`, `status`, `catatan`, `approved_at`, `created_at`) VALUES
(2, 5, 6, 23, 'approved', NULL, '2026-05-30 21:56:31', '2026-05-30 21:56:08'),
(3, 5, 7, 24, 'approved', NULL, '2026-05-30 21:57:04', '2026-05-30 21:56:08'),
(5, 10, 9, 18, 'pending', NULL, NULL, '2026-05-31 19:01:54'),
(6, 10, 10, 27, 'pending', NULL, NULL, '2026-05-31 19:01:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_cuti_rules`
--

CREATE TABLE `approval_cuti_rules` (
  `id` int(11) NOT NULL,
  `nama_rule` varchar(150) NOT NULL,
  `tipe_pegawai` enum('tendik','dosen') NOT NULL,
  `jabatan_struktural_id` int(11) DEFAULT NULL,
  `unit_kerja_id` int(11) DEFAULT NULL,
  `aktif` enum('ya','tidak') DEFAULT 'ya',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `approval_cuti_rules`
--

INSERT INTO `approval_cuti_rules` (`id`, `nama_rule`, `tipe_pegawai`, `jabatan_struktural_id`, `unit_kerja_id`, `aktif`, `created_at`, `updated_at`) VALUES
(5, 'Cuti Dosen Biasa', 'dosen', 2, NULL, 'ya', '2026-05-30 21:48:07', NULL),
(6, 'Cuti Tendik', 'tendik', NULL, NULL, 'ya', '2026-05-31 18:55:33', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_cuti_rule_steps`
--

CREATE TABLE `approval_cuti_rule_steps` (
  `id` int(11) NOT NULL,
  `rule_id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `approver_type` enum('jabatan_struktural','role','user') NOT NULL,
  `approver_jabatan_struktural_id` int(11) DEFAULT NULL,
  `approver_role_id` int(11) DEFAULT NULL,
  `approver_user_id` int(11) DEFAULT NULL,
  `label` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `approval_cuti_rule_steps`
--

INSERT INTO `approval_cuti_rule_steps` (`id`, `rule_id`, `urutan`, `approver_type`, `approver_jabatan_struktural_id`, `approver_role_id`, `approver_user_id`, `label`, `created_at`) VALUES
(6, 5, 1, 'jabatan_struktural', 4, NULL, NULL, 'Cuti Dosen Biasa', '2026-05-30 21:49:05'),
(7, 5, 2, 'jabatan_struktural', 5, NULL, NULL, 'Approval Dekan', '2026-05-30 21:49:36'),
(9, 6, 1, 'jabatan_struktural', 11, NULL, NULL, 'Cuti Tendik', '2026-05-31 18:58:37'),
(10, 6, 2, 'jabatan_struktural', 7, NULL, NULL, 'Cuti Warek II', '2026-05-31 18:58:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cuti`
--

CREATE TABLE `cuti` (
  `id` int(11) NOT NULL,
  `kode_cuti` varchar(50) NOT NULL,
  `pegawai_id` int(11) NOT NULL,
  `jenis_cuti` enum('tahunan','sakit','melahirkan','penting','besar','lainnya') NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jumlah_hari` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `file_pendukung` varchar(255) DEFAULT NULL,
  `status` enum('diajukan','disetujui_atasan','disetujui_hr','ditolak','dibatalkan') DEFAULT 'diajukan',
  `catatan` text DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cuti`
--

INSERT INTO `cuti` (`id`, `kode_cuti`, `pegawai_id`, `jenis_cuti`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_hari`, `alasan`, `file_pendukung`, `status`, `catatan`, `approved_by`, `created_at`, `updated_at`) VALUES
(5, 'CT-20260530-6ECF84', 16, 'tahunan', '2026-05-30', '2026-06-01', 1, 'nlkn', NULL, 'disetujui_hr', 'knlknlk', 24, '2026-05-30 21:56:08', '2026-05-30 21:57:04'),
(10, 'CT-20260531-B9E852', 11, 'tahunan', '2026-06-01', '2026-06-02', 2, 'sadasd', NULL, 'diajukan', 'dasdsa', NULL, '2026-05-31 19:01:54', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan_fungsional`
--

CREATE TABLE `jabatan_fungsional` (
  `id` int(11) NOT NULL,
  `nama_jabatan` varchar(150) NOT NULL,
  `angka_kredit_min` decimal(8,2) DEFAULT 0.00,
  `angka_kredit_max` decimal(8,2) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatan_fungsional`
--

INSERT INTO `jabatan_fungsional` (`id`, `nama_jabatan`, `angka_kredit_min`, `angka_kredit_max`, `urutan`, `keterangan`) VALUES
(1, 'Asisten Ahli', 150.00, 200.00, 1, 'Asisten Ahli'),
(2, 'Lektor', 200.00, 300.00, 2, 'Lektor'),
(3, 'Lektor Kepala', 450.00, 650.00, 3, 'Lektor Kepala'),
(4, 'Guru Besar', 650.00, 1000.00, 4, 'Guru Besar');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan_struktural`
--

CREATE TABLE `jabatan_struktural` (
  `id` int(11) NOT NULL,
  `nama_jabatan` varchar(150) NOT NULL,
  `level_jabatan` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatan_struktural`
--

INSERT INTO `jabatan_struktural` (`id`, `nama_jabatan`, `level_jabatan`, `keterangan`) VALUES
(1, 'Kabiro Kemahasiswaan', '1', 'Kepala Biro Kemahasiswaan'),
(2, 'Dosen', '1', 'Dosen'),
(3, 'Tenaga Kependidikan', '1', 'Tenaga Kependidikan'),
(4, 'Kaprodi', '2', 'Kaprodi'),
(5, 'Dekan', '3', 'Dekan'),
(6, 'Warek I', '5', 'Warek 1'),
(7, 'Warek 2', '5', 'Warek 2'),
(8, 'Warek 3', '5', 'Warek 3'),
(9, 'Rektor', '5', 'Rektor'),
(10, 'Kepala Biro Sarpras', '1', 'Kepala Biro Sarpras'),
(11, 'Kabiro Kepegawaian', '2', 'Kabiro Kepegawaian');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan_struktural_permissions`
--

CREATE TABLE `jabatan_struktural_permissions` (
  `id` int(11) NOT NULL,
  `jabatan_struktural_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatan_struktural_permissions`
--

INSERT INTO `jabatan_struktural_permissions` (`id`, `jabatan_struktural_id`, `permission_id`, `created_at`) VALUES
(1, 5, 14, '2026-05-30 21:44:24'),
(2, 5, 13, '2026-05-30 21:44:24'),
(3, 5, 12, '2026-05-30 21:44:24'),
(4, 5, 10, '2026-05-30 21:44:24'),
(5, 5, 11, '2026-05-30 21:44:24'),
(6, 5, 9, '2026-05-30 21:44:24'),
(7, 5, 16, '2026-05-30 21:44:24'),
(8, 5, 17, '2026-05-30 21:44:24'),
(9, 5, 15, '2026-05-30 21:44:24'),
(15, 11, 14, '2026-05-30 21:45:17'),
(16, 11, 13, '2026-05-30 21:45:17'),
(17, 11, 12, '2026-05-30 21:45:17'),
(18, 11, 10, '2026-05-30 21:45:17'),
(19, 11, 11, '2026-05-30 21:45:17'),
(20, 11, 9, '2026-05-30 21:45:17'),
(21, 11, 6, '2026-05-30 21:45:17'),
(22, 11, 8, '2026-05-30 21:45:17'),
(23, 11, 7, '2026-05-30 21:45:17'),
(24, 11, 5, '2026-05-30 21:45:17'),
(25, 11, 16, '2026-05-30 21:45:17'),
(26, 11, 17, '2026-05-30 21:45:17'),
(27, 11, 15, '2026-05-30 21:45:17'),
(28, 4, 14, '2026-05-30 21:45:39'),
(29, 4, 13, '2026-05-30 21:45:39'),
(30, 4, 12, '2026-05-30 21:45:39'),
(31, 4, 10, '2026-05-30 21:45:39'),
(32, 4, 11, '2026-05-30 21:45:39'),
(33, 4, 9, '2026-05-30 21:45:39'),
(34, 4, 16, '2026-05-30 21:45:39'),
(35, 4, 17, '2026-05-30 21:45:39'),
(36, 4, 15, '2026-05-30 21:45:39'),
(37, 10, 13, '2026-05-30 21:46:21'),
(38, 10, 12, '2026-05-30 21:46:21'),
(39, 10, 17, '2026-05-30 21:46:21'),
(40, 10, 15, '2026-05-30 21:46:21'),
(41, 9, 14, '2026-05-30 21:46:46'),
(42, 9, 13, '2026-05-30 21:46:46'),
(43, 9, 12, '2026-05-30 21:46:46'),
(44, 9, 10, '2026-05-30 21:46:46'),
(45, 9, 11, '2026-05-30 21:46:46'),
(46, 9, 9, '2026-05-30 21:46:46'),
(47, 9, 16, '2026-05-30 21:46:46'),
(48, 9, 17, '2026-05-30 21:46:46'),
(49, 9, 15, '2026-05-30 21:46:46'),
(50, 3, 13, '2026-05-30 21:47:05'),
(51, 3, 12, '2026-05-30 21:47:05'),
(52, 3, 16, '2026-05-30 21:47:05'),
(53, 3, 17, '2026-05-30 21:47:05'),
(54, 3, 15, '2026-05-30 21:47:05'),
(55, 6, 14, '2026-05-30 21:47:34'),
(56, 6, 13, '2026-05-30 21:47:34'),
(57, 6, 12, '2026-05-30 21:47:34'),
(58, 6, 10, '2026-05-30 21:47:34'),
(59, 6, 11, '2026-05-30 21:47:34'),
(60, 6, 9, '2026-05-30 21:47:34'),
(61, 6, 16, '2026-05-30 21:47:34'),
(62, 6, 17, '2026-05-30 21:47:34'),
(63, 6, 15, '2026-05-30 21:47:34'),
(70, 2, 13, '2026-05-31 18:33:39'),
(71, 2, 12, '2026-05-31 18:33:39'),
(72, 2, 16, '2026-05-31 18:33:39'),
(73, 2, 17, '2026-05-31 18:33:39'),
(74, 2, 15, '2026-05-31 18:33:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_sarpras`
--

CREATE TABLE `kategori_sarpras` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_sarpras`
--

INSERT INTO `kategori_sarpras` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Listrik', 'Kerusakan atau gangguan kelistrikan'),
(2, 'Jaringan Internet', 'Masalah koneksi internet dan perangkat jaringan'),
(3, 'Ruang Kelas', 'Kerusakan fasilitas ruang kelas'),
(4, 'Kebersihan', 'Laporan kebersihan lingkungan kampus'),
(5, 'Peralatan Kantor', 'Kerusakan perangkat kerja dan kantor');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komplain_sarpras`
--

CREATE TABLE `komplain_sarpras` (
  `id` int(11) NOT NULL,
  `kode_komplain` varchar(50) NOT NULL,
  `pelapor_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto_awal` varchar(255) DEFAULT NULL,
  `foto_selesai` varchar(255) DEFAULT NULL,
  `status` enum('diajukan','diproses','dijawab','selesai') DEFAULT 'diajukan',
  `petugas_id` int(11) DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `solusi` text DEFAULT NULL,
  `solusi_by` int(11) DEFAULT NULL,
  `solusi_at` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `komplain_sarpras`
--

INSERT INTO `komplain_sarpras` (`id`, `kode_komplain`, `pelapor_id`, `kategori_id`, `lokasi`, `judul`, `deskripsi`, `foto_awal`, `foto_selesai`, `status`, `petugas_id`, `catatan_admin`, `solusi`, `solusi_by`, `solusi_at`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(1, 'KP-20260530-37E855', 20, 1, 'Lantai 2', 'lampu mati', 'jhvvkjblb', NULL, NULL, 'selesai', 19, 'sudah dikerjakan', 'sudah dikerjakan', 19, '2026-05-31 06:39:31', '2026-05-31 06:39:31', '2026-05-30 21:58:05', '2026-05-31 11:39:31'),
(2, 'KP-20260531-2037BC', 20, 2, 'Lantai 2', 'wifi lemot', 'wifi lemot', NULL, NULL, 'diproses', 19, 'akan dicek terlebih dahulu', 'akan dicek terlebih dahulu', 19, '2026-05-31 07:15:51', NULL, '2026-05-31 12:15:16', '2026-05-31 12:15:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `module` varchar(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` datetime DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tipe_pegawai` enum('tendik','dosen') NOT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `nidn` varchar(50) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `unit_kerja_id` int(11) DEFAULT NULL,
  `jabatan_struktural_id` int(11) DEFAULT NULL,
  `jabatan_fungsional_id` int(11) DEFAULT NULL,
  `status_kepegawaian` enum('tetap','kontrak','honorer','magang') DEFAULT 'tetap',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id`, `user_id`, `tipe_pegawai`, `nip`, `nidn`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `email`, `no_hp`, `alamat`, `unit_kerja_id`, `jabatan_struktural_id`, `jabatan_fungsional_id`, `status_kepegawaian`, `foto`, `created_at`, `updated_at`) VALUES
(3, 11, 'dosen', '12', '0707069402', 'citra', 'Kediri', '1990-03-01', 'P', 'dosen@gmail.com', '081234234234', 'Jalan Bypass Krian KM 33, Jl. Parengan, Semawut, Balongbendo, Kec. BalongBendo, Kabupaten Sidoarjo, Jawa Timur 61262', NULL, 2, 1, 'tetap', NULL, '2026-05-30 17:38:23', NULL),
(11, 18, 'tendik', '111', NULL, 'reni', 'Malang', '1990-01-01', 'P', 'reni@gmail.com', '081234123123', 'Krian', 2, 11, NULL, 'tetap', NULL, '2026-05-30 21:39:00', '2026-05-31 18:50:01'),
(12, 19, 'tendik', '222', NULL, 'Mifta', 'Kediri', '1998-01-01', 'L', 'mifta@gmail.com', '08111111111', 'ashdasnda', 1, 10, NULL, 'tetap', NULL, '2026-05-30 21:39:40', NULL),
(13, 21, 'tendik', '333', NULL, 'Eviomita', 'Malang', '1990-02-01', 'P', 'eviomita@gmail.com', '081222333444', 'asdkasdasb', 3, 6, NULL, 'tetap', NULL, '2026-05-30 21:40:23', NULL),
(14, 22, 'tendik', '444', NULL, 'martina', 'Malang', '1990-08-01', 'P', 'martina@gmail.com', '081333444222', 'sknlkasndlka', 3, 9, NULL, 'tetap', NULL, '2026-05-30 21:41:03', NULL),
(15, 23, 'dosen', '666', '6666', 'rusina', 'Malang', '1990-02-01', 'P', 'rusina@gmail.com', '081999888999', 'Jalan Bypass Krian KM 33, Jl. Parengan, Semawut, Balongbendo, Kec. BalongBendo, Kabupaten Sidoarjo, Jawa Timur 61262', 6, 4, 1, 'tetap', NULL, '2026-05-30 21:51:35', NULL),
(16, 20, 'dosen', '071108', '08808', 'Rony Kriswibowo', 'Kediri', '1994-06-07', 'L', 'rony@gmail.com', '081234234456', 'Jalan Bypass Krian KM 33, Jl. Parengan, Semawut, Balongbendo, Kec. BalongBendo, Kabupaten Sidoarjo, Jawa Timur 61262', 6, 2, 1, 'tetap', NULL, '2026-05-30 21:53:30', NULL),
(17, 24, 'dosen', '090909', '090909', 'dekan', 'Malang', '1998-01-01', 'L', 'dekan@gmail.com', '081234456', 'Jalan Bypass Krian KM 33, Jl. Parengan, Semawut, Balongbendo, Kec. BalongBendo, Kabupaten Sidoarjo, Jawa Timur 61262', 4, 5, 3, 'tetap', NULL, '2026-05-30 21:55:37', NULL),
(18, 25, 'dosen', '121212', '121212', 'danu', 'Malang', '1987-07-01', 'L', 'danu@gmail.com', '081234675847', 'krian', 5, 1, 1, 'tetap', NULL, '2026-05-30 22:01:43', NULL),
(19, 27, 'dosen', '555', '5555', 'yunil', 'Kediri', '1989-02-01', 'P', 'yunil@gmail.com', '082334555666', 'Jalan Bypass Krian KM 33, Jl. Parengan, Semawut, Balongbendo, Kec. BalongBendo, Kabupaten Sidoarjo, Jawa Timur 61262', 3, 7, 2, 'tetap', NULL, '2026-05-31 19:01:22', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_jabatan_fungsional`
--

CREATE TABLE `pengajuan_jabatan_fungsional` (
  `id` int(11) NOT NULL,
  `kode_pengajuan` varchar(50) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  `jabatan_fungsional_tujuan_id` int(11) NOT NULL,
  `angka_kredit_diajukan` decimal(8,2) DEFAULT 0.00,
  `file_pengajuan` varchar(255) DEFAULT NULL,
  `file_pak` varchar(255) DEFAULT NULL,
  `status` enum('draft','diajukan','verifikasi_admin','revisi','diproses','disetujui','ditolak') DEFAULT 'draft',
  `catatan` text DEFAULT NULL,
  `tanggal_pengajuan` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `approval_1_status` enum('menunggu','disetujui','revisi','ditolak') DEFAULT 'menunggu',
  `approval_1_by` int(11) DEFAULT NULL,
  `approval_1_at` datetime DEFAULT NULL,
  `approval_2_status` enum('menunggu','disetujui','revisi','ditolak') DEFAULT 'menunggu',
  `approval_2_by` int(11) DEFAULT NULL,
  `approval_2_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan_jabatan_fungsional`
--

INSERT INTO `pengajuan_jabatan_fungsional` (`id`, `kode_pengajuan`, `dosen_id`, `jabatan_fungsional_tujuan_id`, `angka_kredit_diajukan`, `file_pengajuan`, `file_pak`, `status`, `catatan`, `tanggal_pengajuan`, `tanggal_selesai`, `approval_1_status`, `approval_1_by`, `approval_1_at`, `approval_2_status`, `approval_2_by`, `approval_2_at`, `created_at`, `updated_at`) VALUES
(1, 'JF-20260530-A93890', 3, 2, 200.00, NULL, NULL, 'disetujui', 'klnklnl', '2026-05-30 00:00:00', '2026-06-06 00:00:00', 'menunggu', NULL, NULL, 'menunggu', NULL, NULL, '2026-05-30 18:00:12', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `module` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL,
  `label` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `module`, `action`, `label`, `description`, `created_at`) VALUES
(1, 'users', 'view', 'Lihat User dan Role', NULL, '2026-05-30 16:06:42'),
(2, 'users', 'create', 'Tambah User', NULL, '2026-05-30 16:06:42'),
(3, 'users', 'update', 'Ubah User', NULL, '2026-05-30 16:06:42'),
(4, 'users', 'delete', 'Hapus User', NULL, '2026-05-30 16:06:42'),
(5, 'pegawai', 'view', 'Lihat Kepegawaian', NULL, '2026-05-30 16:06:42'),
(6, 'pegawai', 'create', 'Tambah Pegawai/Dosen', NULL, '2026-05-30 16:06:42'),
(7, 'pegawai', 'update', 'Ubah Pegawai/Dosen', NULL, '2026-05-30 16:06:42'),
(8, 'pegawai', 'delete', 'Hapus Pegawai/Dosen', NULL, '2026-05-30 16:06:42'),
(9, 'jafung', 'view', 'Lihat Jabatan Fungsional', NULL, '2026-05-30 16:06:42'),
(10, 'jafung', 'create', 'Ajukan Jabatan Fungsional', NULL, '2026-05-30 16:06:42'),
(11, 'jafung', 'verify', 'Verifikasi Jabatan Fungsional', NULL, '2026-05-30 16:06:42'),
(12, 'cuti', 'view', 'Lihat Cuti', NULL, '2026-05-30 16:06:42'),
(13, 'cuti', 'create', 'Ajukan Cuti', NULL, '2026-05-30 16:06:42'),
(14, 'cuti', 'approve', 'Approval Cuti', NULL, '2026-05-30 16:06:42'),
(15, 'sarpras', 'view', 'Lihat Sarpras', NULL, '2026-05-30 16:06:42'),
(16, 'sarpras', 'create', 'Buat Komplain', NULL, '2026-05-30 16:06:42'),
(17, 'sarpras', 'update', 'Update Komplain', NULL, '2026-05-30 16:06:42'),
(18, 'proposal', 'view', 'Lihat Proposal', NULL, '2026-05-30 16:06:42'),
(19, 'proposal', 'create', 'Buat Proposal', NULL, '2026-05-30 16:06:42'),
(20, 'proposal', 'update', 'Edit Proposal Sendiri', NULL, '2026-05-30 16:06:42'),
(21, 'proposal', 'verify', 'Verifikasi Proposal', NULL, '2026-05-30 16:06:42'),
(22, 'proposal', 'approve', 'Approve Proposal', NULL, '2026-05-30 16:06:42'),
(23, 'settings', 'view', 'Lihat Setting', NULL, '2026-05-30 16:06:42'),
(24, 'settings', 'update', 'Ubah Setting', NULL, '2026-05-30 16:06:42'),
(26, 'reports', 'view', 'Lihat Laporan', NULL, '2026-05-31 17:34:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proposal`
--

CREATE TABLE `proposal` (
  `id` int(11) NOT NULL,
  `kode_proposal` varchar(50) NOT NULL,
  `unit_mahasiswa_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `jenis_kegiatan` varchar(150) DEFAULT NULL,
  `tanggal_kegiatan` date DEFAULT NULL,
  `lokasi_kegiatan` varchar(150) DEFAULT NULL,
  `anggaran` decimal(15,2) DEFAULT 0.00,
  `file_proposal` varchar(255) DEFAULT NULL,
  `status` enum('draft','diajukan','verifikasi_admin','revisi','disetujui','ditolak','selesai') DEFAULT 'draft',
  `catatan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `proposal`
--

INSERT INTO `proposal` (`id`, `kode_proposal`, `unit_mahasiswa_id`, `user_id`, `judul`, `jenis_kegiatan`, `tanggal_kegiatan`, `lokasi_kegiatan`, `anggaran`, `file_proposal`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'PR-20260530-65EB53', 1, 26, 'Penerapan Teknologi Wearable Smartwatch untuk Monitoring Kesehatan: Mengatasi Keterbatasan Literasi Digital Masyarakat demi peningkatan kualitas hidup Masyarakat (SDGs 3)', 'pelatihan', '2026-07-12', 'krian', 1000000.00, NULL, 'selesai', 'adskbdkasb', '2026-05-30 22:03:31', '2026-05-30 22:04:01'),
(4, 'PR-20260531-0D7C57', 1, 26, 'Adopsi dan Pemahaman Teknologi Smartwatch di Kalangan Masyarakat Desa Sembung, Wringinanom, Gresik', 'ghgjhg', '2926-07-08', 'gdgdgf', 5000000.00, NULL, 'diajukan', 'vvjhvhvhh', '2026-05-31 12:07:56', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_jabatan_struktural`
--

CREATE TABLE `riwayat_jabatan_struktural` (
  `id` int(11) NOT NULL,
  `pegawai_id` int(11) NOT NULL,
  `jabatan_struktural_id` int(11) NOT NULL,
  `nomor_sk` varchar(100) DEFAULT NULL,
  `file_sk` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Super Admin', 'super_admin', 'Akses penuh ke seluruh sistem'),
(2, 'Admin Kepegawaian', 'admin_kepegawaian', 'Mengelola data kepegawaian'),
(3, 'Kabiro Kepegawaian', 'kabiro_kepegawaian', 'Mengatur approval cuti dan notifikasi jafung'),
(4, 'Kepala Sarpras', 'kepala_sarpras', 'Mengelola komplain sarpras'),
(5, 'Admin Kemahasiswaan', 'admin_kemahasiswaan', 'Mengelola proposal mahasiswa'),
(6, 'Pimpinan', 'pimpinan', 'Melihat dashboard dan laporan'),
(7, 'Pegawai Tendik', 'pegawai', 'Akses pegawai Tendik'),
(8, 'Dosen', 'dosen', 'Akses dosen'),
(9, 'Mahasiswa', 'mahasiswa', 'Akses pengajuan proposal'),
(20, 'Kabiro Kemahasiswaan', 'kabiro_kemahasiswaan', 'Mengelola proposal mahasiswa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES
(1, 1, 14, '2026-05-30 16:06:42'),
(2, 1, 13, '2026-05-30 16:06:42'),
(3, 1, 12, '2026-05-30 16:06:42'),
(4, 1, 10, '2026-05-30 16:06:42'),
(5, 1, 11, '2026-05-30 16:06:42'),
(6, 1, 9, '2026-05-30 16:06:42'),
(7, 1, 6, '2026-05-30 16:06:42'),
(8, 1, 8, '2026-05-30 16:06:42'),
(9, 1, 7, '2026-05-30 16:06:42'),
(10, 1, 5, '2026-05-30 16:06:42'),
(11, 1, 22, '2026-05-30 16:06:42'),
(12, 1, 19, '2026-05-30 16:06:42'),
(13, 1, 20, '2026-05-30 16:06:42'),
(14, 1, 21, '2026-05-30 16:06:42'),
(15, 1, 18, '2026-05-30 16:06:42'),
(16, 1, 16, '2026-05-30 16:06:42'),
(17, 1, 17, '2026-05-30 16:06:42'),
(18, 1, 15, '2026-05-30 16:06:42'),
(19, 1, 24, '2026-05-30 16:06:42'),
(20, 1, 23, '2026-05-30 16:06:42'),
(21, 1, 2, '2026-05-30 16:06:42'),
(22, 1, 4, '2026-05-30 16:06:42'),
(23, 1, 3, '2026-05-30 16:06:42'),
(24, 1, 1, '2026-05-30 16:06:42'),
(66, 5, 22, '2026-05-30 16:06:42'),
(67, 5, 19, '2026-05-30 16:06:42'),
(68, 5, 20, '2026-05-30 16:06:42'),
(69, 5, 21, '2026-05-30 16:06:42'),
(70, 5, 18, '2026-05-30 16:06:42'),
(76, 7, 13, '2026-05-30 16:06:42'),
(77, 7, 12, '2026-05-30 16:06:42'),
(78, 7, 16, '2026-05-30 16:06:42'),
(79, 7, 17, '2026-05-30 16:06:42'),
(80, 7, 15, '2026-05-30 16:06:42'),
(83, 8, 13, '2026-05-30 16:06:42'),
(84, 8, 12, '2026-05-30 16:06:42'),
(85, 8, 10, '2026-05-30 16:06:42'),
(86, 8, 9, '2026-05-30 16:06:42'),
(87, 8, 16, '2026-05-30 16:06:42'),
(88, 8, 17, '2026-05-30 16:06:42'),
(89, 8, 15, '2026-05-30 16:06:42'),
(95, 4, 14, '2026-05-30 21:42:10'),
(96, 4, 13, '2026-05-30 21:42:10'),
(97, 4, 12, '2026-05-30 21:42:10'),
(98, 4, 16, '2026-05-30 21:42:10'),
(99, 4, 17, '2026-05-30 21:42:10'),
(100, 4, 15, '2026-05-30 21:42:10'),
(101, 6, 14, '2026-05-30 21:42:53'),
(102, 6, 13, '2026-05-30 21:42:53'),
(103, 6, 12, '2026-05-30 21:42:53'),
(104, 6, 10, '2026-05-30 21:42:53'),
(105, 6, 11, '2026-05-30 21:42:53'),
(106, 6, 9, '2026-05-30 21:42:53'),
(107, 6, 22, '2026-05-30 21:42:53'),
(108, 6, 18, '2026-05-30 21:42:53'),
(109, 6, 16, '2026-05-30 21:42:53'),
(110, 6, 17, '2026-05-30 21:42:53'),
(111, 6, 15, '2026-05-30 21:42:53'),
(112, 20, 13, '2026-05-30 21:43:45'),
(113, 20, 12, '2026-05-30 21:43:45'),
(114, 20, 22, '2026-05-30 21:43:45'),
(115, 20, 19, '2026-05-30 21:43:45'),
(116, 20, 20, '2026-05-30 21:43:45'),
(117, 20, 21, '2026-05-30 21:43:45'),
(118, 20, 18, '2026-05-30 21:43:45'),
(119, 9, 19, '2026-05-31 12:09:18'),
(120, 9, 20, '2026-05-31 12:09:18'),
(121, 9, 18, '2026-05-31 12:09:18'),
(122, 5, 26, '2026-05-31 17:34:35'),
(124, 6, 26, '2026-05-31 17:34:35'),
(125, 1, 26, '2026-05-31 17:34:35'),
(153, 2, 14, '2026-05-31 18:37:48'),
(154, 2, 13, '2026-05-31 18:37:48'),
(155, 2, 12, '2026-05-31 18:37:48'),
(156, 2, 10, '2026-05-31 18:37:48'),
(157, 2, 11, '2026-05-31 18:37:48'),
(158, 2, 9, '2026-05-31 18:37:48'),
(159, 2, 6, '2026-05-31 18:37:48'),
(160, 2, 8, '2026-05-31 18:37:48'),
(161, 2, 7, '2026-05-31 18:37:48'),
(162, 2, 5, '2026-05-31 18:37:48'),
(163, 3, 14, '2026-05-31 18:37:52'),
(164, 3, 13, '2026-05-31 18:37:52'),
(165, 3, 12, '2026-05-31 18:37:52'),
(166, 3, 10, '2026-05-31 18:37:52'),
(167, 3, 11, '2026-05-31 18:37:52'),
(168, 3, 9, '2026-05-31 18:37:52'),
(169, 3, 6, '2026-05-31 18:37:52'),
(170, 3, 8, '2026-05-31 18:37:52'),
(171, 3, 7, '2026-05-31 18:37:52'),
(172, 3, 5, '2026-05-31 18:37:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sertifikasi_pelatihan_dosen`
--

CREATE TABLE `sertifikasi_pelatihan_dosen` (
  `id` int(11) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  `jenis` enum('sertifikasi','pelatihan') NOT NULL,
  `nama_kegiatan` varchar(200) NOT NULL,
  `penyelenggara` varchar(200) DEFAULT NULL,
  `nomor_sertifikat` varchar(100) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `file_sertifikat` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `setting_notifikasi_jafung`
--

CREATE TABLE `setting_notifikasi_jafung` (
  `id` int(11) NOT NULL,
  `jabatan_fungsional_id` int(11) NOT NULL,
  `minimal_masa_jabatan_bulan` int(11) DEFAULT 24,
  `minimal_angka_kredit` decimal(8,2) DEFAULT 0.00,
  `reminder_sebelum_bulan` int(11) DEFAULT 3,
  `aktif` enum('ya','tidak') DEFAULT 'ya',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracking_cuti`
--

CREATE TABLE `tracking_cuti` (
  `id` int(11) NOT NULL,
  `cuti_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tracking_cuti`
--

INSERT INTO `tracking_cuti` (`id`, `cuti_id`, `status`, `catatan`, `updated_by`, `created_at`) VALUES
(1, 5, 'diajukan', 'Pengajuan cuti dibuat.', 20, '2026-05-30 21:56:08'),
(2, 5, 'disetujui_atasan', 'Pengajuan cuti disetujui oleh Cuti Dosen Biasa.', 23, '2026-05-30 21:56:31'),
(3, 5, 'disetujui_hr', 'Pengajuan cuti disetujui oleh Approval Dekan.', 24, '2026-05-30 21:57:04'),
(4, 10, 'diajukan', 'Pengajuan cuti dibuat.', 18, '2026-05-31 19:01:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracking_jabatan_fungsional`
--

CREATE TABLE `tracking_jabatan_fungsional` (
  `id` int(11) NOT NULL,
  `pengajuan_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tracking_jabatan_fungsional`
--

INSERT INTO `tracking_jabatan_fungsional` (`id`, `pengajuan_id`, `status`, `catatan`, `updated_by`, `created_at`) VALUES
(1, 1, 'disetujui', 'klnklnl', 1, '2026-05-30 18:00:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracking_komplain`
--

CREATE TABLE `tracking_komplain` (
  `id` int(11) NOT NULL,
  `komplain_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tracking_komplain`
--

INSERT INTO `tracking_komplain` (`id`, `komplain_id`, `status`, `catatan`, `updated_by`, `created_at`) VALUES
(1, 1, 'diajukan', 'Komplain diajukan oleh pelapor dan menunggu jawaban Kepala Biro Sarpras.', 20, '2026-05-30 21:58:05'),
(4, 1, 'diproses', ',asbasbd', 19, '2026-05-31 11:39:09'),
(5, 1, 'dijawab', 'sudah dijawab', 19, '2026-05-31 11:39:21'),
(6, 1, 'selesai', 'sudah dikerjakan', 19, '2026-05-31 11:39:31'),
(7, 2, 'diajukan', 'Komplain diajukan oleh pelapor dan menunggu jawaban Kepala Biro Sarpras.', 20, '2026-05-31 12:15:16'),
(8, 2, 'diproses', 'akan dicek terlebih dahulu', 19, '2026-05-31 12:15:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracking_proposal`
--

CREATE TABLE `tracking_proposal` (
  `id` int(11) NOT NULL,
  `proposal_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tracking_proposal`
--

INSERT INTO `tracking_proposal` (`id`, `proposal_id`, `status`, `catatan`, `updated_by`, `created_at`) VALUES
(1, 1, 'draft', 'adskbdkasb', 26, '2026-05-30 22:03:31'),
(2, 1, 'selesai', 'adskbdkasb', 25, '2026-05-30 22:04:01'),
(9, 4, 'diajukan', 'vvjhvhvhh', 26, '2026-05-31 12:07:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_kerja`
--

CREATE TABLE `unit_kerja` (
  `id` int(11) NOT NULL,
  `nama_unit` varchar(150) NOT NULL,
  `kode_unit` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `unit_kerja`
--

INSERT INTO `unit_kerja` (`id`, `nama_unit`, `kode_unit`, `keterangan`) VALUES
(1, 'Biro Sarana Prasarana', 'SARPRAS', 'Unit pelayanan sarana prasarana'),
(2, 'Biro Kepegawaian', 'BK', 'Unit pengelola data pegawai dan dosen'),
(3, 'Fakultas Ilmu Kesehatan', 'FIK', 'Unit akademik ilmu kesehatan'),
(4, 'Fakultas Teknologi dan Bisnis', 'FTB', 'Unit akademik teknologi dan bisnis'),
(5, 'Biro Kemahasiswaan', 'BKM', 'Unit layanan organisasi dan kegiatan mahasiswa'),
(6, 'Sistem Informasi', 'SI', 'Sistem Informasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_mahasiswa`
--

CREATE TABLE `unit_mahasiswa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_unit` varchar(150) NOT NULL,
  `jenis_unit` enum('ormawa','ukm','himpunan','komunitas') DEFAULT 'ormawa',
  `pembina` varchar(150) DEFAULT NULL,
  `ketua` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `unit_mahasiswa`
--

INSERT INTO `unit_mahasiswa` (`id`, `user_id`, `nama_unit`, `jenis_unit`, `pembina`, `ketua`, `email`, `no_hp`, `status`, `created_at`, `updated_at`) VALUES
(1, 26, 'Badan Eksekutif Mahasiswa', 'ormawa', 'Siti Aminah', 'Raka Mahendra', 'bem@example.com', '081299900001', 'active', '2026-05-06 09:00:00', '2026-05-30 22:02:53'),
(2, 17, 'UKM Seni dan Budaya', 'ukm', 'Dewi Anggraini', 'Nadia Putri', 'ukm.seni@example.com', '081299900002', 'active', '2026-05-06 09:10:00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@example.com', '$2y$10$a9ii5KRs2vB1NRAr7z/BLerP61/n4AhPtAiSyqatrFn8.kEpIWSOy', 1, 'active', NULL, '2026-05-30 15:36:36', '2026-05-30 15:36:36'),
(18, 'reni', 'reni@gmail.com', '$2y$10$XSZgG96d6txAeox9jogey.ymJsT6p9IZGhcL.G2KmKAVDhUf3CgB2', 3, 'active', NULL, '2026-05-30 21:31:46', NULL),
(19, 'mifta', 'mifta@gmail.com', '$2y$10$NCh0YFnhuzyJke7dAH2HQOFTAKPWEPQ8sLaXR70Ww2YW0WhY2bWOa', 4, 'active', NULL, '2026-05-30 21:32:08', NULL),
(20, 'Rony Kriswibowo', 'rony@gmail.com', '$2y$10$hurCmGTP9v8diL9g5Kv0D.z14Fun.mTlX.qUQJlrtNUYhnpvs6we6', 8, 'active', NULL, '2026-05-30 21:32:45', NULL),
(21, 'eviomita', 'eviomita@gmail.com', '$2y$10$HJ4AQli4vSGZiZRBEFQ/fOOND0PnUJBAaXGQIovXx3BEVW9va.pIy', 6, 'active', NULL, '2026-05-30 21:33:25', NULL),
(22, 'martina', 'martina@gmail.com', '$2y$10$TRaW/M1VzWHOg9cBgQvcR.98pNgqj6KXevcC3/I.Jy0qtEzbfw/6u', 6, 'active', NULL, '2026-05-30 21:34:02', NULL),
(23, 'rusina', 'rusina@gmail.com', '$2y$10$lfHIDb/OLKRglAvlHlX6heP1ywjEkT6h0I.0Qia8rG1B7Q6cGlGF6', 6, 'active', NULL, '2026-05-30 21:50:46', NULL),
(24, 'dekan', 'dekan@gmail.com', '$2y$10$D8CeyzPAtPCPgCjgdc4xpusNDsBBvX3hja1ktLdfxhSyxeBXtessm', 6, 'active', NULL, '2026-05-30 21:54:54', NULL),
(25, 'danu', 'danu@gmail.com', '$2y$10$thv6.nU5273nrEsCYCUa/eZCLRuyr/RDlOh74.mc2HwElJEZf2gRu', 20, 'active', NULL, '2026-05-30 22:00:45', NULL),
(26, 'mhs', 'mhs@gmail.com', '$2y$10$DWSYClhTdQBoIfFE3vivi.Cf87DzJ1h9bx8sXGHTYVjlfenSThdIC', 9, 'active', NULL, '2026-05-30 22:02:08', NULL),
(27, 'yunil', 'yunil@gmail.com', '$2y$10$dPUNn14Kj/c1ps./NW3JL.U.z6VZ6II8iwHzAzdY3F7/Xa6xrpAVO', 6, 'active', NULL, '2026-05-31 19:00:21', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_additional_roles`
--

CREATE TABLE `user_additional_roles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `approval_cuti_logs`
--
ALTER TABLE `approval_cuti_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuti_id` (`cuti_id`),
  ADD KEY `step_id` (`step_id`),
  ADD KEY `approver_user_id` (`approver_user_id`);

--
-- Indeks untuk tabel `approval_cuti_rules`
--
ALTER TABLE `approval_cuti_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jabatan_struktural_id` (`jabatan_struktural_id`),
  ADD KEY `unit_kerja_id` (`unit_kerja_id`);

--
-- Indeks untuk tabel `approval_cuti_rule_steps`
--
ALTER TABLE `approval_cuti_rule_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rule_id` (`rule_id`),
  ADD KEY `approver_jabatan_struktural_id` (`approver_jabatan_struktural_id`),
  ADD KEY `approver_role_id` (`approver_role_id`),
  ADD KEY `approver_user_id` (`approver_user_id`);

--
-- Indeks untuk tabel `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_cuti` (`kode_cuti`),
  ADD KEY `pegawai_id` (`pegawai_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indeks untuk tabel `jabatan_fungsional`
--
ALTER TABLE `jabatan_fungsional`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jabatan_struktural`
--
ALTER TABLE `jabatan_struktural`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jabatan_struktural_permissions`
--
ALTER TABLE `jabatan_struktural_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jabatan_struktural_id` (`jabatan_struktural_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indeks untuk tabel `kategori_sarpras`
--
ALTER TABLE `kategori_sarpras`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `komplain_sarpras`
--
ALTER TABLE `komplain_sarpras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_komplain` (`kode_komplain`),
  ADD KEY `pelapor_id` (`pelapor_id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `petugas_id` (`petugas_id`),
  ADD KEY `solusi_by` (`solusi_by`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD UNIQUE KEY `nidn` (`nidn`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `unit_kerja_id` (`unit_kerja_id`),
  ADD KEY `jabatan_struktural_id` (`jabatan_struktural_id`),
  ADD KEY `jabatan_fungsional_id` (`jabatan_fungsional_id`);

--
-- Indeks untuk tabel `pengajuan_jabatan_fungsional`
--
ALTER TABLE `pengajuan_jabatan_fungsional`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pengajuan` (`kode_pengajuan`),
  ADD KEY `dosen_id` (`dosen_id`),
  ADD KEY `jabatan_fungsional_tujuan_id` (`jabatan_fungsional_tujuan_id`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_permission` (`module`,`action`);

--
-- Indeks untuk tabel `proposal`
--
ALTER TABLE `proposal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_proposal` (`kode_proposal`),
  ADD KEY `unit_mahasiswa_id` (`unit_mahasiswa_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `riwayat_jabatan_struktural`
--
ALTER TABLE `riwayat_jabatan_struktural`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pegawai_id` (`pegawai_id`),
  ADD KEY `jabatan_struktural_id` (`jabatan_struktural_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indeks untuk tabel `sertifikasi_pelatihan_dosen`
--
ALTER TABLE `sertifikasi_pelatihan_dosen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dosen_id` (`dosen_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `setting_notifikasi_jafung`
--
ALTER TABLE `setting_notifikasi_jafung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jabatan_fungsional_id` (`jabatan_fungsional_id`);

--
-- Indeks untuk tabel `tracking_cuti`
--
ALTER TABLE `tracking_cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuti_id` (`cuti_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indeks untuk tabel `tracking_jabatan_fungsional`
--
ALTER TABLE `tracking_jabatan_fungsional`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_id` (`pengajuan_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indeks untuk tabel `tracking_komplain`
--
ALTER TABLE `tracking_komplain`
  ADD PRIMARY KEY (`id`),
  ADD KEY `komplain_id` (`komplain_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indeks untuk tabel `tracking_proposal`
--
ALTER TABLE `tracking_proposal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_id` (`proposal_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indeks untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `unit_mahasiswa`
--
ALTER TABLE `unit_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- Indeks untuk tabel `user_additional_roles`
--
ALTER TABLE `user_additional_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `assigned_by` (`assigned_by`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `approval_cuti_logs`
--
ALTER TABLE `approval_cuti_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `approval_cuti_rules`
--
ALTER TABLE `approval_cuti_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `approval_cuti_rule_steps`
--
ALTER TABLE `approval_cuti_rule_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `jabatan_fungsional`
--
ALTER TABLE `jabatan_fungsional`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jabatan_struktural`
--
ALTER TABLE `jabatan_struktural`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `jabatan_struktural_permissions`
--
ALTER TABLE `jabatan_struktural_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT untuk tabel `kategori_sarpras`
--
ALTER TABLE `kategori_sarpras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `komplain_sarpras`
--
ALTER TABLE `komplain_sarpras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_jabatan_fungsional`
--
ALTER TABLE `pengajuan_jabatan_fungsional`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `proposal`
--
ALTER TABLE `proposal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `riwayat_jabatan_struktural`
--
ALTER TABLE `riwayat_jabatan_struktural`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT untuk tabel `sertifikasi_pelatihan_dosen`
--
ALTER TABLE `sertifikasi_pelatihan_dosen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `setting_notifikasi_jafung`
--
ALTER TABLE `setting_notifikasi_jafung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tracking_cuti`
--
ALTER TABLE `tracking_cuti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tracking_jabatan_fungsional`
--
ALTER TABLE `tracking_jabatan_fungsional`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tracking_komplain`
--
ALTER TABLE `tracking_komplain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tracking_proposal`
--
ALTER TABLE `tracking_proposal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `unit_mahasiswa`
--
ALTER TABLE `unit_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `user_additional_roles`
--
ALTER TABLE `user_additional_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `approval_cuti_logs`
--
ALTER TABLE `approval_cuti_logs`
  ADD CONSTRAINT `approval_cuti_logs_ibfk_1` FOREIGN KEY (`cuti_id`) REFERENCES `cuti` (`id`),
  ADD CONSTRAINT `approval_cuti_logs_ibfk_2` FOREIGN KEY (`step_id`) REFERENCES `approval_cuti_rule_steps` (`id`),
  ADD CONSTRAINT `approval_cuti_logs_ibfk_3` FOREIGN KEY (`approver_user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `approval_cuti_rules`
--
ALTER TABLE `approval_cuti_rules`
  ADD CONSTRAINT `approval_cuti_rules_ibfk_1` FOREIGN KEY (`jabatan_struktural_id`) REFERENCES `jabatan_struktural` (`id`),
  ADD CONSTRAINT `approval_cuti_rules_ibfk_2` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`);

--
-- Ketidakleluasaan untuk tabel `approval_cuti_rule_steps`
--
ALTER TABLE `approval_cuti_rule_steps`
  ADD CONSTRAINT `approval_cuti_rule_steps_ibfk_1` FOREIGN KEY (`rule_id`) REFERENCES `approval_cuti_rules` (`id`),
  ADD CONSTRAINT `approval_cuti_rule_steps_ibfk_2` FOREIGN KEY (`approver_jabatan_struktural_id`) REFERENCES `jabatan_struktural` (`id`),
  ADD CONSTRAINT `approval_cuti_rule_steps_ibfk_3` FOREIGN KEY (`approver_role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `approval_cuti_rule_steps_ibfk_4` FOREIGN KEY (`approver_user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `cuti`
--
ALTER TABLE `cuti`
  ADD CONSTRAINT `cuti_ibfk_1` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`),
  ADD CONSTRAINT `cuti_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `jabatan_struktural_permissions`
--
ALTER TABLE `jabatan_struktural_permissions`
  ADD CONSTRAINT `jabatan_struktural_permissions_ibfk_1` FOREIGN KEY (`jabatan_struktural_id`) REFERENCES `jabatan_struktural` (`id`),
  ADD CONSTRAINT `jabatan_struktural_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`);

--
-- Ketidakleluasaan untuk tabel `komplain_sarpras`
--
ALTER TABLE `komplain_sarpras`
  ADD CONSTRAINT `komplain_sarpras_ibfk_1` FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `komplain_sarpras_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_sarpras` (`id`),
  ADD CONSTRAINT `komplain_sarpras_ibfk_3` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `komplain_sarpras_ibfk_4` FOREIGN KEY (`solusi_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `pegawai_ibfk_2` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`),
  ADD CONSTRAINT `pegawai_ibfk_3` FOREIGN KEY (`jabatan_struktural_id`) REFERENCES `jabatan_struktural` (`id`),
  ADD CONSTRAINT `pegawai_ibfk_4` FOREIGN KEY (`jabatan_fungsional_id`) REFERENCES `jabatan_fungsional` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengajuan_jabatan_fungsional`
--
ALTER TABLE `pengajuan_jabatan_fungsional`
  ADD CONSTRAINT `pengajuan_jabatan_fungsional_ibfk_1` FOREIGN KEY (`dosen_id`) REFERENCES `pegawai` (`id`),
  ADD CONSTRAINT `pengajuan_jabatan_fungsional_ibfk_2` FOREIGN KEY (`jabatan_fungsional_tujuan_id`) REFERENCES `jabatan_fungsional` (`id`);

--
-- Ketidakleluasaan untuk tabel `proposal`
--
ALTER TABLE `proposal`
  ADD CONSTRAINT `proposal_ibfk_1` FOREIGN KEY (`unit_mahasiswa_id`) REFERENCES `unit_mahasiswa` (`id`),
  ADD CONSTRAINT `proposal_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `riwayat_jabatan_struktural`
--
ALTER TABLE `riwayat_jabatan_struktural`
  ADD CONSTRAINT `riwayat_jabatan_struktural_ibfk_1` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`),
  ADD CONSTRAINT `riwayat_jabatan_struktural_ibfk_2` FOREIGN KEY (`jabatan_struktural_id`) REFERENCES `jabatan_struktural` (`id`);

--
-- Ketidakleluasaan untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`);

--
-- Ketidakleluasaan untuk tabel `sertifikasi_pelatihan_dosen`
--
ALTER TABLE `sertifikasi_pelatihan_dosen`
  ADD CONSTRAINT `sertifikasi_pelatihan_dosen_ibfk_1` FOREIGN KEY (`dosen_id`) REFERENCES `pegawai` (`id`);

--
-- Ketidakleluasaan untuk tabel `setting_notifikasi_jafung`
--
ALTER TABLE `setting_notifikasi_jafung`
  ADD CONSTRAINT `setting_notifikasi_jafung_ibfk_1` FOREIGN KEY (`jabatan_fungsional_id`) REFERENCES `jabatan_fungsional` (`id`);

--
-- Ketidakleluasaan untuk tabel `tracking_cuti`
--
ALTER TABLE `tracking_cuti`
  ADD CONSTRAINT `tracking_cuti_ibfk_1` FOREIGN KEY (`cuti_id`) REFERENCES `cuti` (`id`),
  ADD CONSTRAINT `tracking_cuti_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `tracking_jabatan_fungsional`
--
ALTER TABLE `tracking_jabatan_fungsional`
  ADD CONSTRAINT `tracking_jabatan_fungsional_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_jabatan_fungsional` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tracking_jabatan_fungsional_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `tracking_komplain`
--
ALTER TABLE `tracking_komplain`
  ADD CONSTRAINT `tracking_komplain_ibfk_1` FOREIGN KEY (`komplain_id`) REFERENCES `komplain_sarpras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tracking_komplain_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `tracking_proposal`
--
ALTER TABLE `tracking_proposal`
  ADD CONSTRAINT `tracking_proposal_ibfk_1` FOREIGN KEY (`proposal_id`) REFERENCES `proposal` (`id`),
  ADD CONSTRAINT `tracking_proposal_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `unit_mahasiswa`
--
ALTER TABLE `unit_mahasiswa`
  ADD CONSTRAINT `unit_mahasiswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Ketidakleluasaan untuk tabel `user_additional_roles`
--
ALTER TABLE `user_additional_roles`
  ADD CONSTRAINT `user_additional_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_additional_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `user_additional_roles_ibfk_3` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
