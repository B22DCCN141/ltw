-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3307
-- Thời gian đã tạo: Th6 25, 2025 lúc 04:53 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `user_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `baidang`
--

CREATE TABLE `baidang` (
  `id` int(11) NOT NULL,
  `tieude` text DEFAULT NULL,
  `noidung` text NOT NULL,
  `ngaydang` datetime DEFAULT current_timestamp(),
  `luotxem` int(10) UNSIGNED DEFAULT 0,
  `nguoitao_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `baidang`
--

INSERT INTO `baidang` (`id`, `tieude`, `noidung`, `ngaydang`, `luotxem`, `nguoitao_id`, `user_id`) VALUES
(21, 'Chúc mừng sinh nhật khách hàng tháng 1', 'Chúng tôi xin gửi lời chúc mừng sinh nhật đến các khách hàng sinh trong tháng 1. Cảm ơn bạn đã đồng hành cùng chúng tôi!', '2025-05-30 21:30:36', 0, 3, 31),
(22, 'Tặng voucher Giáng Sinh 2024', 'Nhân dịp Giáng Sinh, mỗi khách hàng sẽ nhận được một voucher trị giá 100.000đ khi mua hàng từ 20/12 đến 26/12.', '2025-05-30 21:30:36', 0, 21, 0),
(23, 'Ưu đãi sinh nhật dành riêng cho bạn!', 'Hãy kiểm tra tài khoản để nhận voucher 150.000đ nhân dịp sinh nhật của bạn trong tháng này.', '2025-05-30 21:30:36', 0, 3, 0),
(24, 'Cập nhật điều kiện trở thành khách hàng VIP', 'Khách hàng chi tiêu tích lũy trên 10 triệu trong 6 tháng gần nhất sẽ được nâng cấp lên VIP và nhận nhiều ưu đãi đặc biệt.', '2025-05-30 21:30:36', 0, 21, 0),
(25, 'Xin chúc mừng các khách hàng mới trở thành VIP!', 'Chúng tôi trân trọng thông báo danh sách khách hàng được nâng cấp lên VIP trong tháng vừa qua.', '2025-05-30 21:30:36', 0, 3, 0),
(26, 'Voucher mừng Quốc Khánh 2/9', 'Nhận ngay voucher 200.000đ khi mua hàng từ 30/8 đến 3/9.', '2025-05-30 21:30:36', 0, 21, 0),
(27, 'Lì xì Tết Nguyên Đán 2025', 'Mỗi khách hàng sẽ được tặng lì xì đầu năm từ 50.000đ đến 200.000đ, tùy theo hạng mức thành viên.', '2025-05-30 21:30:36', 0, 3, 0),
(28, 'Tri ân khách hàng thân thiết', 'Tặng phiếu giảm giá 20% cho khách hàng đã gắn bó trên 1 năm.', '2025-05-30 21:30:36', 0, 21, 0),
(29, 'Ra mắt sản phẩm chăm sóc da mới', 'Khám phá dòng sản phẩm chăm sóc da tự nhiên vừa ra mắt, đặc biệt ưu đãi cho khách hàng VIP.', '2025-05-30 21:30:36', 0, 3, 0),
(30, 'Black Friday - Giảm giá khủng', 'Giảm đến 70% toàn bộ sản phẩm trong 3 ngày từ 24 đến 26/11.', '2025-05-30 21:30:36', 0, 21, 0),
(40, 'Chúc mừng sinh nhật Nguyễn Văn A', 'Chúc bạn có một ngày sinh nhật thật vui vẻ và hạnh phúc!', '2025-05-31 02:43:10', 0, 3, 41),
(42, 'Chúc mừng sinh nhật Nguyễn Văn A', 'Chúc Nguyễn Văn A có một ngày sinh nhật thật vui vẻ và hạnh phúc!', '2025-05-31 02:46:43', 0, 3, 3),
(43, 'Chúc mừng sinh nhật Nguyễn Thị D', 'Chúc Nguyễn Thị D có một ngày sinh nhật thật vui vẻ và hạnh phúc!', '2025-05-31 02:48:52', 0, 3, 9);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bill`
--

CREATE TABLE `bill` (
  `id` int(11) NOT NULL,
  `khachhang_id` int(11) NOT NULL,
  `tongtien` decimal(12,2) NOT NULL,
  `ngaylap` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bill`
--

INSERT INTO `bill` (`id`, `khachhang_id`, `tongtien`, `ngaylap`) VALUES
(1, 9, 250000.00, '2025-05-30 21:44:16'),
(2, 10, 560000.00, '2025-05-30 21:44:16'),
(3, 11, 1230000.00, '2025-05-30 21:44:16'),
(4, 12, 890000.00, '2025-05-30 21:44:16'),
(5, 19, 300000.00, '2025-05-30 21:44:16'),
(6, 20, 750000.00, '2025-05-30 21:44:16'),
(7, 22, 420000.00, '2025-05-30 21:44:16'),
(8, 23, 660000.00, '2025-05-30 21:44:16'),
(9, 24, 1500000.00, '2025-05-30 21:44:16'),
(10, 25, 980000.00, '2025-05-30 21:44:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL,
  `phanloai` enum('vip','thuong','moi') DEFAULT 'moi',
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `created_at` datetime DEFAULT current_timestamp(),
  `ngaysinh` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `fullname`, `tel`, `address`, `email`, `password`, `role`, `phanloai`, `avatar`, `created_at`, `ngaysinh`) VALUES
(3, 'admin', 'Nguyễn Văn A', '0909123456', 'HN', 'a@example.com', '12345', 'admin', 'moi', '../uploads/685a91e6ee3ea.png', '2025-01-29 22:19:35', '1985-05-20'),
(9, 'userd', 'Nguyễn Thị D', '012312332', 'QN', 'g@example.com', '12345', 'customer', 'moi', '../uploads/685ad4afc8070.jpg', '2023-02-01 22:19:35', '1990-05-31'),
(10, 'userb', 'Nguyễn Văn B', '0123123352', 'HNHN', 'b@gmail.com', '12345', 'customer', 'thuong', '../uploads/685ad4a97d7d8.jpg', '2025-05-29 22:19:35', '1988-05-31'),
(11, 'userc', 'Trần Văn C', '012739124', 'HN', 'c@gmail.com', '12345', 'customer', 'thuong', '../uploads/685ad4a252eb2.jpg', '2025-05-29 22:19:35', '1992-03-05'),
(12, 'usera', 'Nguyễn Văn A', '012324124421', 'HN', 'a@gmail.com', '12345', 'customer', 'thuong', '../uploads/685ad49b374e3.jpg', '2025-05-29 22:19:35', '1987-09-12'),
(19, 'userd1', 'Trịnh Văn D', '01274924343', 'QN', 'd1@example.com', '12345', 'customer', 'thuong', '../uploads/685ad4939f2a3.jpg', '2024-05-16 22:19:35', '1995-01-30'),
(20, 'usert', 'Tô Thị T', '012746823', 'HN', 't@gmail.com', '12345', 'customer', 'thuong', '../uploads/685ad48c667dc.png', '2025-05-29 22:19:35', '1993-11-23'),
(21, 'admin1', 'Nguyễn Văn B', '01274214', 'TB', 'admin@gmail.com', '12345', 'admin', 'thuong', '../uploads/685ad44aa7c4b.jpg', '2025-05-29 22:19:35', '1989-06-17'),
(22, 'userb1', 'Nguyễn Văn B', '0124124124', 'HN', 'b1@gmail.com', '12345', 'customer', 'moi', '../uploads/685ad44259a40.jpg', '2025-05-29 22:19:35', '1991-02-14'),
(23, 'userc1', 'Nguyễn Văn C', '012412412', 'TB', 'c1@gmail.com', '12345', 'customer', 'vip', '../uploads/685ad4393221a.jpg', '2025-05-29 22:19:35', '1994-05-30'),
(24, 'userd2', 'Trần Văn D', '09128484', 'HN', 'd23@Gmail.com', '12345', 'customer', 'vip', '../uploads/685ad4bc7bfbe.jpg', '2025-05-29 22:19:35', '1986-10-25'),
(25, 'userd3', 'Trần Văn D', '09128484', 'HN', 'd2@Gmail.com', '12345', 'customer', 'vip', '../uploads/685ad4c50da81.jpg', '2025-05-29 22:19:35', '1990-05-03'),
(28, 'usera2', 'Trần Văn A', '012412455', 'TB', 'a2@gmail.com', '$2y$10$H17OWEUvabpQrAR.QrRGMO1kZnh2WPLJBRYrf12sn1l6lP2.1vwM.', 'customer', 'vip', '../uploads/685ad39539970.jpg', '2025-01-29 22:19:35', '1982-12-11'),
(29, 'usera3', 'Trần Văn A', '0124124125', 'TB', 'a3@gmail.com', '12345', 'customer', 'moi', '../uploads/685ad38d372fa.jpg', '2025-03-29 22:19:35', '1996-04-21'),
(30, 'userd4', 'Tạ Thị D', '02734325', 'CD', 'd4@gmail.com', '12345', 'customer', 'moi', '../uploads/685ad385733c2.png', '2025-01-29 23:05:32', '1987-09-30'),
(31, 'usert1', 'Tạ Văn T', '0124', 'HN', 't@gmail.com1', '12345', 'customer', 'moi', '../uploads/685ad0f49c730.jpg', '2025-05-30 13:38:40', '1991-01-19'),
(32, 'usera32', 'Trần Văn A', '01241241252', 'TB', 'a31@gmail.com', '12345', 'customer', 'moi', '../uploads/685ad0ec74811.jpg', '2025-05-30 17:21:14', '1993-11-27'),
(40, 'usera322', 'Trần Văn A', '012412412521', 'TB', 'a312@gmail.com', '12345', 'customer', 'moi', '../uploads/685ad0a0b64a5.jpg', '2025-05-30 23:18:48', '2004-03-11');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `baidang`
--
ALTER TABLE `baidang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoitao_id` (`nguoitao_id`);

--
-- Chỉ mục cho bảng `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khachhang_id` (`khachhang_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `baidang`
--
ALTER TABLE `baidang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT cho bảng `bill`
--
ALTER TABLE `bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `baidang`
--
ALTER TABLE `baidang`
  ADD CONSTRAINT `baidang_ibfk_1` FOREIGN KEY (`nguoitao_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bill`
--
ALTER TABLE `bill`
  ADD CONSTRAINT `bill_ibfk_1` FOREIGN KEY (`khachhang_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
