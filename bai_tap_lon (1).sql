-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 27, 2025 lúc 03:40 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `bai_tap_lon`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bao_tri`
--

CREATE TABLE `bao_tri` (
  `ma_baotri` varchar(20) NOT NULL,
  `ma_thietbi` varchar(20) DEFAULT NULL,
  `ngay_baotri` date DEFAULT NULL,
  `noidung` text DEFAULT NULL,
  `chiphi` decimal(15,0) DEFAULT NULL,
  `nguoiphutrach` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bao_tri`
--

INSERT INTO `bao_tri` (`ma_baotri`, `ma_thietbi`, `ngay_baotri`, `noidung`, `chiphi`, `nguoiphutrach`) VALUES
('BT03', 'TB003', '2025-01-10', 'Kiểm tra cổng mạng và dây cáp', 300000, 'Lê Văn B');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phong_may`
--

CREATE TABLE `phong_may` (
  `ma_phong` varchar(20) NOT NULL,
  `ten_phong` varchar(100) NOT NULL,
  `loai_phong` varchar(100) NOT NULL,
  `so_luong` int(11) DEFAULT 0,
  `trang_thai` varchar(50) DEFAULT 'Hoạt động',
  `vi_tri` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phong_may`
--

INSERT INTO `phong_may` (`ma_phong`, `ten_phong`, `loai_phong`, `so_luong`, `trang_thai`, `vi_tri`) VALUES
('c203', 'phòng lab', 'Thực hành', 30, 'Đang sử dụng', 'tầng 2'),
('PM01', 'Phòng Máy 1', 'Phòng thực hành CNTT', 25, 'Hoạt động', 'Tầng 1 - Nhà A'),
('PM02', 'Phòng Máy 2', 'Phòng học lý thuyết', 20, 'Đang bảo trì', 'Tầng 2'),
('PM03', 'Phòng Máy 3', 'Phòng thực hành mạng', 30, 'Hoạt động', 'Tầng 3 - Nhà B');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thiet_bi`
--

CREATE TABLE `thiet_bi` (
  `ma_thietbi` varchar(20) NOT NULL,
  `ten_thietbi` varchar(100) NOT NULL,
  `loai_thietbi` varchar(100) DEFAULT NULL,
  `ngay_cap` date DEFAULT NULL,
  `tinh_trang` varchar(50) DEFAULT 'Tốt',
  `gia_tien` decimal(15,0) DEFAULT NULL,
  `ma_phong` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thiet_bi`
--

INSERT INTO `thiet_bi` (`ma_thietbi`, `ten_thietbi`, `loai_thietbi`, `ngay_cap`, `tinh_trang`, `gia_tien`, `ma_phong`) VALUES
('TB003', 'Switch Cisco 24 port', 'Thiết bị mạng', '2023-02-01', 'Hoạt động', 8000000, 'PM03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'nguyễn văn a', '$2y$10$66Ej/lF3s.3zUZMNDqWG..p4mrtc9zZxeV3Y4aVAurCzIQfVIJ41i', '2025-10-27 04:44:22');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bao_tri`
--
ALTER TABLE `bao_tri`
  ADD PRIMARY KEY (`ma_baotri`),
  ADD KEY `bao_tri_ibfk_1` (`ma_thietbi`);

--
-- Chỉ mục cho bảng `phong_may`
--
ALTER TABLE `phong_may`
  ADD PRIMARY KEY (`ma_phong`);

--
-- Chỉ mục cho bảng `thiet_bi`
--
ALTER TABLE `thiet_bi`
  ADD PRIMARY KEY (`ma_thietbi`),
  ADD KEY `thiet_bi_ibfk_1` (`ma_phong`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bao_tri`
--
ALTER TABLE `bao_tri`
  ADD CONSTRAINT `bao_tri_ibfk_1` FOREIGN KEY (`ma_thietbi`) REFERENCES `thiet_bi` (`ma_thietbi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `thiet_bi`
--
ALTER TABLE `thiet_bi`
  ADD CONSTRAINT `thiet_bi_ibfk_1` FOREIGN KEY (`ma_phong`) REFERENCES `phong_may` (`ma_phong`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
