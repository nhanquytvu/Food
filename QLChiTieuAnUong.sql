-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: db
-- Thời gian đã tạo: Th10 14, 2025 lúc 04:02 PM
-- Phiên bản máy phục vụ: 8.0.44
-- Phiên bản PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `QLChiTieuAnUong`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `expenses`
--

CREATE TABLE `expenses` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `budget` decimal(10,2) NOT NULL,
  `days` int NOT NULL,
  `suggestion` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `expenses`
--

INSERT INTO `expenses` (`id`, `user_id`, `budget`, `days`, `suggestion`, `created_at`) VALUES
(1, 1, 50000.00, 1, 'Gợi ý món ăn cho 1 ngày (Tự nấu):\n- Trứng luộc (5,000đ)\n- Thịt kho tàu (50,000đ)\n- Rau muống xào (10,000đ)\n', '2025-11-14 15:23:37'),
(2, 1, 1000000.00, 1, 'Gợi ý món ăn cho 1 ngày (Tự nấu):\n- Trứng luộc (5,000đ)\n- Thịt kho tàu (50,000đ)\n- Rau muống xào (10,000đ)\n', '2025-11-14 15:25:05'),
(3, 1, 1000000.00, 1, 'Gợi ý món ăn cho 1 ngày (Ăn tiệm):\n- Bún bò Huế (40,000đ)\n- Cơm tấm sườn bì (35,000đ)\n', '2025-11-14 15:25:07'),
(4, 1, 500000.00, 1, 'Gợi ý món ăn cho 1 ngày (Tự nấu):\n- Thịt kho tàu (50,000đ)\n- Trứng luộc (5,000đ)\n- Rau muống xào (10,000đ)\n', '2025-11-14 15:40:19'),
(5, 1, 50000.00, 1, 'Gợi ý món ăn cho 1 ngày (Ăn tiệm):\n- Cơm tấm sườn bì (35,000đ)\n- Bún bò Huế (40,000đ)\n', '2025-11-14 15:41:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `foods`
--

CREATE TABLE `foods` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `foods`
--

INSERT INTO `foods` (`id`, `name`, `price`, `type`) VALUES
(1, 'Cơm tấm sườn bì', 35000.00, 'tiem'),
(2, 'Bún bò Huế', 40000.00, 'tiem'),
(3, 'Trứng luộc', 5000.00, 'nau'),
(4, 'Rau muống xào', 10000.00, 'nau'),
(5, 'Thịt kho tàu', 50000.00, 'nau');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `recipes`
--

CREATE TABLE `recipes` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `ingredients` text NOT NULL,
  `instructions` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `recipes`
--

INSERT INTO `recipes` (`id`, `title`, `description`, `ingredients`, `instructions`, `image`, `created_at`) VALUES
(1, 'cơm xào bò (og già nấu:>)', '', '1 con bò', 'này tự sử:v', '【哲风壁纸】卡皮巴拉-卡通.png', '2025-11-14 15:48:27'),
(2, 'dsadasd', 'dsadasd', 'dsadasd', 'áddasd', '【哲风壁纸】卡皮巴拉-卡通.png', '2025-11-14 15:51:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'phuoc', 'dsadasdhsfhsagf@gmail.com', '$2y$10$.hxnpWjS9rK6bpc4cIcwg.c1Gnbp1toZgSeqnRaWaf/1RbYQY96ui'),
(2, 'admin', 'sagsahfsajfasgf@gmail.com', '$2y$10$kKaLATvKXX5uIL/NuaYgc.R5zntXP5NofLIQgQQahzaygCIUNNjse');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
