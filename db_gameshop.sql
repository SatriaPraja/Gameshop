-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2020 pada 15.59
-- Versi server: 10.4.10-MariaDB
-- Versi PHP: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_gameshop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_admin1`
--

CREATE TABLE `tb_admin1` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `admin_telp` varchar(20) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_admin1`
--

INSERT INTO `tb_admin1` (`admin_id`, `admin_name`, `username`, `password`, `admin_telp`, `admin_email`, `admin_address`) VALUES
(1, 'Satria ', 'admin', '81dc9bdb52d04dc20036dbd8313ed055', '+6281228622810', 'satriadutapc@gmail.com', 'Jl Kademangan, Desa Klapagading-Wangon-Banyumas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_category1`
--

CREATE TABLE `tb_category1` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_category1`
--

INSERT INTO `tb_category1` (`category_id`, `category_name`) VALUES
(1, 'Adventure'),
(2, 'Racing'),
(3, 'Battle Royale'),
(5, 'FPS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_product1`
--

CREATE TABLE `tb_product1` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_description` text NOT NULL,
  `product_image` varchar(100) NOT NULL,
  `product_status` tinyint(1) NOT NULL DEFAULT current_timestamp(),
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_product1`
--

INSERT INTO `tb_product1` (`product_id`, `category_id`, `product_name`, `product_price`, `product_description`, `product_image`, `product_status`, `date_created`) VALUES
(1, 3, 'Pubg Steam', 200000, '<p>PlayerUnknown&#39;s Battlegrounds (sering disingkat PUBG) adalah sebuah permainan dengan genre battle royale,&nbsp;<br />\r\nyang para pemainnya bisa bermain dengan 100 orang sekaligus secara daring. Di dalam permainan ini pemain<br />\r\nbisa bermain solo, tim 2 orang, dan tim 4 orang,&nbsp;serta bisa mengundang teman untuk bergabung ke dalam permainan sebagai tim.</p>\r\n', 'produk1606482003.jpg', 1, '2020-11-27 13:58:56'),
(2, 1, 'Ark Survival Evolved', 150000, 'Ark: Survival Evolved adalah video game aksi hidup petualangan yang dikembangkan oleh Studio Wildcard, \r\nbekerja sama dengan Instinct Games, Efecto Studios, dan Virtual Basement. Dalam permainan, pemain harus \r\nbertahan hidup terdampar di sebuah pulau yang dipenuhi dinosaurus yang berkeliaran dan hewan prasejarah \r\nlainnya,  bahaya alam, dan pemain manusia yang berpotensi memusuhi.\r\n', 'produk1606485482.jpg', 1, '2020-11-27 13:58:02'),
(3, 2, 'Asphalt 9-Nitro', 200000, 'Asphalt adalah serangkaian game balap yang dikembangkan dan dirilis oleh Gameloft. Permainan pertama dalam seri ini adalah Asphalt: Urban GT. Asphalt 6: \r\nAdrenalin merupakan seri pertama dari permainan video ini yang akan dirilis untuk sistem operasi Mac OS X.', 'produk1606485711.png', 1, '2020-11-27 14:01:51'),
(4, 5, 'Point Blank', 100000, 'Point Blank adalah sebuah permainan komputer ber-genre FPS yang dimainkan secara online. Permainan ini dikembangkan oleh Zepetto dari Korea Selatan dan \r\ndipublikasikan oleh Zepetto. Selain di Korea Selatan, permainan ini mempunyai server sendiri di beberapa negara seperti Thailand, Rusia, Indonesia, Brasil, \r\nTurki, Amerika Serikat, dan Peru. Di Indonesia, permainan ini sekarang telah dikelola oleh Zepetto.\r\nPoint Blank berkisah tentang perseteruan antara Free Rebels dan pemerintah yang dalam hal ini adalah Counter Terrorist Force (CT-Force).', 'produk1606485755.jpg', 1, '2020-11-27 14:02:35');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_admin1`
--
ALTER TABLE `tb_admin1`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indeks untuk tabel `tb_category1`
--
ALTER TABLE `tb_category1`
  ADD PRIMARY KEY (`category_id`);

--
-- Indeks untuk tabel `tb_product1`
--
ALTER TABLE `tb_product1`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_admin1`
--
ALTER TABLE `tb_admin1`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tb_category1`
--
ALTER TABLE `tb_category1`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tb_product1`
--
ALTER TABLE `tb_product1`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
