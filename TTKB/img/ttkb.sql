-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 07 May 2026, 03:02:58
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ttkb`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(20) NOT NULL,
  `parola` int(20) NOT NULL,
  `daire_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `kullanici_adi`, `parola`, `daire_no`) VALUES
(1, 'burak', 12345, 1),
(2, 'ferit', 12345, 2),
(5, 'Tuğçe', 12345, 5);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `rehber`
--

CREATE TABLE `rehber` (
  `Id` int(11) NOT NULL,
  `Ad` varchar(25) NOT NULL,
  `Soyad` varchar(25) NOT NULL,
  `Unvan` varchar(20) NOT NULL,
  `OdaNo` varchar(5) NOT NULL,
  `Telefon` varchar(15) NOT NULL,
  `daire_no` int(10) NOT NULL,
  `CepNo` varchar(15) NOT NULL,
  `Foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `rehber`
--

INSERT INTO `rehber` (`Id`, `Ad`, `Soyad`, `Unvan`, `OdaNo`, `Telefon`, `daire_no`, `CepNo`, `Foto`) VALUES
(12, 'HAMZA', ' GÜRBÜZ', 'Daire Başkanı', '301', '413 4396', 3, '', ''),
(13, 'NUR KİRAZ ', 'AKKAŞ', 'Daire Başkanı', '254', '413-4404', 1, '', ''),
(14, 'MUSTAFA ', 'KILIÇ', 'Daire Başkanı', '314', '413 4375', 4, '', ''),
(17, 'Ekrem', 'Koz', 'Daire Başkanı', '204', '431254', 4, '', ''),
(19, 'burak', 'karakaş', 'Memur', '104', '4134525', 6, '', 'img/1778108218_indir.jpg'),
(21, 'Aynur', 'ARSLAN', 'Şube Müdürü', '245', '4134320', 2, '', 'img/1778109321_indir.jpg'),
(22, 'BURAK', 'KARAKAŞ', 'Uzman', '', '413-', 1, '', 'img/1778110801_indir.jpg');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `rehber`
--
ALTER TABLE `rehber`
  ADD PRIMARY KEY (`Id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `rehber`
--
ALTER TABLE `rehber`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
