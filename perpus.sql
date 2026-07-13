-- Database: `Perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` varchar(6) PRIMARY KEY NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--
INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
('ADM001', 'elsa', 'elsa1234');

CREATE TABLE `kepala_sekolah` (
  `id_kepsek` varchar(6) PRIMARY KEY NOT NULL,
  `username_kepsek` varchar(10) NOT NULL,
  `password_kepsek` varchar(100) NOT NULL
) 
;

--
-- Dumping data for table `kepala_sekolah`
--

INSERT INTO `kepala_sekolah` (`id_kepsek`, `username_kepsek`, `password_kepsek`) VALUES
('KPS001', 'budi', 'budi1234');

CREATE TABLE `siswa` (
  `id_siswa` varchar(6) PRIMARY KEY NOT NULL,
  `username_siswa` varchar(10) NOT NULL,
  `password_siswa` varchar(100) NOT NULL,
  `nama_siswa` varchar(50) NOT NULL,
  `no_telp` varchar(12) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `kelas` varchar(4) NOT NULL
) 
;

--
-- Dumping data for table `siswa`
--
INSERT INTO `siswa` (`id_siswa`, `username_siswa`, `password_siswa`, `nama_siswa`, `no_telp`, `alamat`, `kelas`) VALUES
('SIS001', 'anisa', 'anisa1234', 'Anisa Putri', '081234567890', 'Jl. Merdeka No. 123', 'XII'),
('SIS002', 'bambang', 'bambang1234', 'Bambang Prasetyo', '081234567891', 'Jl. Sudirman No. 456', 'XII');
--

CREATE TABLE `anggota` (
  `id_anggota` varchar(6) PRIMARY KEY NOT NULL,
  `id_siswa` varchar(6) NOT NULL,
  `username_anggota` varchar(10) NOT NULL,
  `tgl_daftar` date NOT NULL
) 

;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `id_siswa`, `username_anggota`, `tgl_daftar`) VALUES
('ANG001', 'SIS001', 'anisa', '2023-01-01'),
('ANG002', 'SIS002', 'bambang', '2023-01-02');

CREATE TABLE `peminjaman` (
  `id_pinjam` varchar(6) PRIMARY KEY NOT NULL,
  `id_anggota` varchar(6) NOT NULL,
  `id_buku` varchar(6) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_pengembalian` date DEFAULT NULL
) 

;

CREATE TABLE `detail_pinjam` (
  `id_pinjam` varchar(6) NOT NULL,
  `id_buku` varchar(6) NOT NULL,
  `jumlah_pinjam` int(2) NOT NULL DEFAULT 1,
  `keterangan` varchar(50) NOT NULL
) 


;


CREATE TABLE `buku` (
  `id_buku` varchar(6) PRIMARY KEY NOT NULL,
  `judul_buku` varchar(50) NOT NULL,
  `pengarang_buku` varchar(20) NOT NULL,
  `penerbit_buku` varchar(20) NOT NULL,
  `tahun_terbit` int(4) NOT NULL,
  `jumlah_buku` int(2) NOT NULL
)
;

CREATE TABLE `kunjungan` (
  `id_kunjungan` varchar(6) PRIMARY KEY NOT NULL,
  `id_anggota` varchar(6) NOT NULL,
  `tgl_kunjungan` date DEFAULT NULL
) 

;
