-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th1 18, 2026 lúc 11:47 AM
-- Phiên bản máy phục vụ: 8.0.30
-- Phiên bản PHP: 8.2.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `duan11`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bill`
--

CREATE TABLE `bill` (
  `bill_id` int NOT NULL,
  `bill_status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `user_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bill_detail`
--

CREATE TABLE `bill_detail` (
  `bill_detail_id` int NOT NULL,
  `bill_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `product_price_sale` decimal(10,2) DEFAULT NULL,
  `product_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `product_img` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `variant_id` int DEFAULT NULL,
  `variant_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `variant_price` decimal(10,2) DEFAULT NULL,
  `variant_quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bill_history`
--

CREATE TABLE `bill_history` (
  `history_id` int NOT NULL,
  `bill_id` int DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `cart_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `variant_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `category_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category_img` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_img`) VALUES
(3, 'Iphone', ''),
(4, 'Sam sung', ''),
(5, 'Redmi', ''),
(6, 'Oppo', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `color`
--

CREATE TABLE `color` (
  `color_id` int NOT NULL,
  `color_value` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `phone`, `address`, `total_amount`, `order_date`, `status`, `user_id`) VALUES
(5, 'Nguyễn Anh Tuấn', 'linhnoxinh@a', '09233444', 'hà noi', 120000.00, '2024-12-05 16:25:53', 'Đã xác nhận', NULL),
(6, 'ansssd', 'linhnoxinh@a', '0', '@cccc', 252012.00, '2024-12-05 16:26:43', 'Đang vận chuyển', NULL),
(7, '0', 'linhnoxinh@a', '0', 'sss', 120000.00, '2024-12-05 16:33:50', 'Đang vận chuyển', NULL),
(8, '0', 'linhnoxinh@gmail.com', '0', 'sss@đ', 120000.00, '2024-12-05 21:55:33', 'Chờ xác nhận', NULL),
(9, '0', 'linhnoxinh@gmail.com', '0', 'ss@s', 132000.00, '2024-12-05 22:10:24', 'Đã xác nhận', NULL),
(10, 'anh tuấn', 'linhnoxinh@a', '365634792', '1ss', 120000.00, '2024-12-06 00:11:26', 'pending', NULL),
(11, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 120000.00, '2024-12-06 00:17:08', 'pending', NULL),
(12, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 120000.00, '2024-12-06 13:08:35', 'Đang vận chuyển', NULL),
(13, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 0.00, '2024-12-06 13:09:09', NULL, NULL),
(14, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 12000.00, '2024-12-06 13:09:17', 'Đã xác nhận', NULL),
(15, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 252000.00, '2024-12-06 13:10:10', 'Đã xác nhận', NULL),
(16, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 0.00, '2024-12-06 13:11:22', NULL, NULL),
(17, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 120000.00, '2024-12-06 13:11:36', 'Đã giao hàng', NULL),
(18, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 120000.00, '2024-12-06 13:35:41', NULL, NULL),
(19, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 0.00, '2024-12-06 13:36:13', NULL, NULL),
(20, 'anh', 'kj@gmail.com', '365634792', 'hà noi', 120000.00, '2024-12-06 13:36:20', NULL, NULL),
(21, 'Pnhhhdh', 'cadich04@gmail.com', '987654321', 'Hà nội', 26000.00, '2024-12-06 17:08:57', NULL, NULL),
(22, 'Phí Tuấn Anh', 'cadich04@gmail.com', '987654321', 'Hà nội', 20000.00, '2024-12-06 17:39:54', 'Đã xác nhận', NULL),
(23, 'Phí Tuấn Anh', 'cadich04@gmail.com', '0987654321', 'Hà nội', 6000.00, '2024-12-06 17:55:23', 'Đã xác nhận', NULL),
(24, 'Phí Tuấn Anh', 'cadich04@gmail.com', '0987654321', 'Hà nội', 6000.00, '2024-12-08 23:12:59', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `quantity`, `price`) VALUES
(4, 5, 'anh tuan', 1, 120000.00),
(5, 6, 'asss', 1, 12000.00),
(6, 6, 'anh', 1, 12.00),
(7, 6, 'anh tuan', 2, 240000.00),
(8, 7, 'anh tuan', 1, 120000.00),
(9, 8, 'anh tuan', 1, 120000.00),
(10, 9, 'anh tuan', 1, 120000.00),
(11, 9, 'asss', 1, 12000.00),
(12, 10, 'anh tuan', 1, 120000.00),
(13, 11, 'anh tuan', 1, 120000.00),
(14, 12, 'anh tuan', 1, 120000.00),
(15, 14, 'asss', 1, 12000.00),
(16, 15, 'anh tuan', 2, 240000.00),
(17, 15, 'asss', 1, 12000.00),
(18, 17, 'anh tuan', 1, 120000.00),
(19, 18, 'anh tuan', 1, 120000.00),
(20, 20, 'anh tuan', 1, 120000.00),
(21, 21, 'Oppo A58', 1, 6000.00),
(22, 21, 'Iphone 15', 1, 20000.00),
(23, 22, 'Iphone 15', 1, 20000.00),
(24, 23, 'Oppo A58', 1, 6000.00),
(25, 24, 'Oppo A58', 1, 6000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `product_id` int NOT NULL,
  `product_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `product_img` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `product_amount` int DEFAULT NULL,
  `product_description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `category_id`, `product_img`, `product_price`, `product_amount`, `product_description`) VALUES
(4, 'SS s24', 6, 's24.png', 19999.00, 99, 'Ultra '),
(5, 'Iphone 15', 6, 'iphone15.png', 20000.00, 120, 'pro max'),
(6, 'Redmi Note 13', 6, 'RedmiNote13.png', 3000.00, 99, 'Note 13'),
(7, 'Oppo A58', 6, 'OppoA58.png', 6000.00, 99, 'Oppo A58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `size`
--

CREATE TABLE `size` (
  `size_id` int NOT NULL,
  `size_value` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('user','admin') COLLATE utf8mb4_general_ci DEFAULT 'user',
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `phone`, `birthday`, `gender`, `address`, `created_at`, `role`, `updated_at`, `status`, `last_login`) VALUES
(10, 'anhtuans', '$2y$10$5Ah3elpgJcBnntXzoB34deslOonqQ6ELa7cMKV4yN98vBjU87tWF.', 'NguyenAnhTuand', 'tuannaph53081@gmail.com', '299393', '1999-02-01', 'Nữ', 'hà nội', '2024-11-16 12:12:21', 'admin', NULL, 'active', NULL),
(11, 'admin', 'adminpassword', '0', 'admin@example.com', '0', NULL, NULL, '', '2024-11-16 17:16:37', 'user', NULL, 'active', NULL),
(13, 'anhtuan1', '$2y$10$LpOMxugQaqK0RLbXhBnCrOOt3.DoDYsWJ0.Yqb7iMSA28QkOV9vF6', 'anh tuấn', 'kj@gmail.com', '365635000', '2000-03-22', 'Nam', 'hà noi', '2024-11-17 00:21:38', 'user', NULL, 'active', NULL),
(14, 'sd', '$2y$10$CiQIuJJfi8rtehpP/o6NduEcrmN/z3MKqhk3TbiWZwU8m8mwfaleq', '0', 'as@d', '0', NULL, NULL, '', '2024-11-17 00:23:00', 'admin', NULL, 'active', NULL),
(15, 'sddd', '$2y$10$Y7oBtPP.LyOd.5lAS60Asu8cV.I7VIxON0Jsn5nIXzVvwum.iLBHy', '0', 'tuannaph53081@gmail', '0', NULL, NULL, '', '2024-11-17 00:23:33', 'admin', NULL, 'active', NULL),
(16, 'adminsss', '$2y$10$CgN/cjVC7Xhukgn6NZPIU.0orHx0v8BKCBp/VWssCvj2A/mA7kIbG', 'Phí Tuấn Anh', 'cadich04@gmail.com', '0987654321', '2024-12-06', 'Nam', 'Hà nội', '2024-11-17 02:44:45', 'admin', NULL, 'active', NULL),
(17, 'sdwss', '$2y$10$VcwEQGQDDHWi97Hx4KdtReKTUY54P5Vda8n5vRInyqRkAsPmiq0/q', '0', 'linhnoxinh@gma', '0', NULL, NULL, '', '2024-11-17 03:11:32', 'user', NULL, 'active', NULL),
(20, 's', '$2y$10$wqxs0Tuzjh3YR9fD3frB7.Nibseday5gNScWWMvtaV2SaedRIFNfi', '0', 'tuantrai239@gmail.com', '0', NULL, NULL, '', '2024-11-17 03:59:32', 'user', NULL, 'active', NULL),
(22, 'anhtuan23', '$2y$10$Lwd5lz4pEFqNLCAhbGWOUOFPGLhCRhWL3tfli6.oPNSog4fksWCu6', 'anh tuấn', 'linhnoxinh@a', '365635000', '1999-09-23', 'Nam', '1ss', '2024-11-18 02:04:47', 'user', NULL, 'active', NULL),
(23, 'anht', '$2y$10$8Gc8oUlFOYLZ7CT/Fp8vtetTHopXmNgGLXQoDbhZdag4MHyS3/pLC', '0', 'linhnoxi@a', '0', NULL, NULL, '', '2024-11-18 03:29:07', 'user', NULL, 'active', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `variant`
--

CREATE TABLE `variant` (
  `variant_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `color_id` int DEFAULT NULL,
  `size_id` int DEFAULT NULL,
  `variant_price` decimal(10,2) DEFAULT NULL,
  `variant_price_sale` decimal(10,2) DEFAULT NULL,
  `variant_amount` int DEFAULT NULL,
  `variant_img` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher`
--

CREATE TABLE `voucher` (
  `voucher_id` int NOT NULL,
  `voucher_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `voucher_value` decimal(10,2) DEFAULT NULL,
  `voucher_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `used_quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `voucher`
--

INSERT INTO `voucher` (`voucher_id`, `voucher_code`, `voucher_value`, `voucher_type`, `start_date`, `end_date`, `quantity`, `used_quantity`) VALUES
(1, 'Hello', 100000.00, '2000', '2024-12-03', '2024-12-04', 1, 0),
(2, 'ddd', 2000.00, 'D2', '2024-12-04', '2024-12-05', 1, 0),
(3, 'sssss', 10000.00, 'ffff', '2004-02-23', '2023-08-24', 13, 0),
(4, 'sss', 1.00, 'fff', '1999-02-22', '2023-02-22', 1, 0),
(5, 'sss', 1.00, 'fff', '2024-12-05', '2024-12-06', 1, 0),
(6, 'Hellos', 20000.00, '2000', '1999-09-23', '9222-02-23', 1, 0),
(7, 'sss', 2000.00, '2', '2222-02-23', '3222-02-22', 1, 0),
(8, 'ssd', 222.00, '33', '3222-02-23', '0022-03-31', 23, 0),
(9, 'anhtuan', 222.00, '1', '2000-11-20', '2025-09-23', 1, 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`bill_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `bill_detail`
--
ALTER TABLE `bill_detail`
  ADD PRIMARY KEY (`bill_detail_id`),
  ADD KEY `bill_id` (`bill_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Chỉ mục cho bảng `bill_history`
--
ALTER TABLE `bill_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `bill_id` (`bill_id`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `color`
--
ALTER TABLE `color`
  ADD PRIMARY KEY (`color_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `size`
--
ALTER TABLE `size`
  ADD PRIMARY KEY (`size_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Chỉ mục cho bảng `variant`
--
ALTER TABLE `variant`
  ADD PRIMARY KEY (`variant_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `color_id` (`color_id`),
  ADD KEY `size_id` (`size_id`);

--
-- Chỉ mục cho bảng `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`voucher_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bill`
--
ALTER TABLE `bill`
  MODIFY `bill_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bill_detail`
--
ALTER TABLE `bill_detail`
  MODIFY `bill_detail_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bill_history`
--
ALTER TABLE `bill_history`
  MODIFY `history_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `color`
--
ALTER TABLE `color`
  MODIFY `color_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `size`
--
ALTER TABLE `size`
  MODIFY `size_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `variant`
--
ALTER TABLE `variant`
  MODIFY `variant_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `voucher`
--
ALTER TABLE `voucher`
  MODIFY `voucher_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bill`
--
ALTER TABLE `bill`
  ADD CONSTRAINT `bill_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `bill_detail`
--
ALTER TABLE `bill_detail`
  ADD CONSTRAINT `bill_detail_ibfk_1` FOREIGN KEY (`bill_id`) REFERENCES `bill` (`bill_id`),
  ADD CONSTRAINT `bill_detail_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  ADD CONSTRAINT `bill_detail_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `variant` (`variant_id`);

--
-- Các ràng buộc cho bảng `bill_history`
--
ALTER TABLE `bill_history`
  ADD CONSTRAINT `bill_history_ibfk_1` FOREIGN KEY (`bill_id`) REFERENCES `bill` (`bill_id`);

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`variant_id`) REFERENCES `variant` (`variant_id`),
  ADD CONSTRAINT `cart_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Các ràng buộc cho bảng `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Các ràng buộc cho bảng `variant`
--
ALTER TABLE `variant`
  ADD CONSTRAINT `variant_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  ADD CONSTRAINT `variant_ibfk_2` FOREIGN KEY (`color_id`) REFERENCES `color` (`color_id`),
  ADD CONSTRAINT `variant_ibfk_3` FOREIGN KEY (`size_id`) REFERENCES `size` (`size_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
