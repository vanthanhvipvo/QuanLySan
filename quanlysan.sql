-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 23, 2025 lúc 11:45 AM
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
-- Cơ sở dữ liệu: `quanlysan`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-booking_202512221914025518', 'a:10:{s:6:\"san_id\";s:1:\"4\";s:9:\"ten_khach\";s:15:\"Võ Văn Thành\";s:13:\"so_dien_thoai\";s:10:\"0367964072\";s:8:\"ngay_dat\";s:10:\"2025-12-24\";s:11:\"gio_bat_dau\";s:5:\"05:00\";s:12:\"gio_ket_thuc\";s:5:\"06:00\";s:7:\"ghi_chu\";N;s:10:\"trang_thai\";s:8:\"da_duyet\";s:17:\"gia_tai_thoi_diem\";s:9:\"150000.00\";s:9:\"tong_tien\";d:150000;}', 1766431742),
('laravel-cache-booking_202512230324115114', 'a:10:{s:6:\"san_id\";s:1:\"1\";s:9:\"ten_khach\";s:15:\"Võ Văn Thành\";s:13:\"so_dien_thoai\";s:10:\"0367964072\";s:8:\"ngay_dat\";s:10:\"2025-12-24\";s:11:\"gio_bat_dau\";s:5:\"05:00\";s:12:\"gio_ket_thuc\";s:5:\"06:00\";s:7:\"ghi_chu\";N;s:10:\"trang_thai\";s:8:\"da_duyet\";s:17:\"gia_tai_thoi_diem\";s:9:\"120000.00\";s:9:\"tong_tien\";d:120000;}', 1766461151),
('laravel-cache-booking_202512230325557857', 'a:10:{s:6:\"san_id\";s:1:\"1\";s:9:\"ten_khach\";s:15:\"Võ Văn Thành\";s:13:\"so_dien_thoai\";s:10:\"0367964072\";s:8:\"ngay_dat\";s:10:\"2025-12-24\";s:11:\"gio_bat_dau\";s:5:\"05:00\";s:12:\"gio_ket_thuc\";s:5:\"06:00\";s:7:\"ghi_chu\";N;s:10:\"trang_thai\";s:8:\"da_duyet\";s:17:\"gia_tai_thoi_diem\";s:9:\"120000.00\";s:9:\"tong_tien\";d:120000;}', 1766461255);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dat_san`
--

CREATE TABLE `dat_san` (
  `iddatsan` bigint(20) UNSIGNED NOT NULL,
  `san_id` bigint(20) UNSIGNED NOT NULL,
  `ten_khach` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(255) NOT NULL,
  `ngay_dat` date NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','huy') NOT NULL DEFAULT 'cho_duyet',
  `gia_tai_thoi_diem` decimal(12,2) DEFAULT NULL,
  `tong_tien` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dat_san`
--

INSERT INTO `dat_san` (`iddatsan`, `san_id`, `ten_khach`, `so_dien_thoai`, `ngay_dat`, `gio_bat_dau`, `gio_ket_thuc`, `ghi_chu`, `trang_thai`, `gia_tai_thoi_diem`, `tong_tien`, `created_at`, `updated_at`) VALUES
(1, 5, 'Võ Văn Thành', '0367964072', '2025-12-22', '05:00:00', '07:00:00', NULL, 'da_duyet', 180000.00, 360000.00, '2025-12-21 08:39:02', '2025-12-21 08:53:01'),
(2, 3, 'Võ Văn Thành', '0367964072', '2025-12-23', '05:00:00', '08:00:00', NULL, 'da_duyet', 150000.00, 450000.00, '2025-12-21 08:44:23', '2025-12-22 03:24:31'),
(4, 7, 'Võ Văn Thành', '0367964072', '2025-12-24', '05:00:00', '07:00:00', NULL, 'da_duyet', 120000.00, 240000.00, '2025-12-22 03:23:30', '2025-12-22 03:24:32'),
(28, 2, 'Võ Văn Thành', '0367964072', '2025-12-24', '05:00:00', '06:00:00', NULL, 'da_duyet', 120000.00, 120000.00, '2025-12-22 11:38:10', '2025-12-22 11:39:23'),
(30, 4, 'Võ Văn Thành', '0367964072', '2025-12-24', '05:00:00', '06:00:00', NULL, 'da_duyet', 150000.00, 150000.00, '2025-12-22 12:15:57', '2025-12-22 12:15:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lien_he`
--

CREATE TABLE `lien_he` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ten` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `so_dien_thoai` varchar(255) DEFAULT NULL,
  `noi_dung` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lien_he`
--

INSERT INTO `lien_he` (`id`, `ten`, `email`, `so_dien_thoai`, `noi_dung`, `created_at`, `updated_at`) VALUES
(1, 'Nguyễn Văn Long', 'nguyenvana@gmail.com', '0901234567', 'Tôi muốn liên hệ đặt sân pickleball.', '2025-12-16 09:28:58', '2025-12-16 09:28:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai_san`
--

CREATE TABLE `loai_san` (
  `idloaisan` bigint(20) UNSIGNED NOT NULL,
  `ten_san` varchar(255) NOT NULL,
  `gia` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loai_san`
--

INSERT INTO `loai_san` (`idloaisan`, `ten_san`, `gia`, `created_at`, `updated_at`) VALUES
(1, 'Sân A - Ngoài Trời', 120000.00, '2025-12-20 20:02:20', '2025-12-20 20:32:19'),
(2, 'Sân B - Trong Nhà', 150000.00, '2025-12-20 20:32:04', '2025-12-20 20:32:04'),
(3, 'Sân C - Sàn Cao Su', 180000.00, '2025-12-20 20:32:39', '2025-12-20 20:32:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_02_131636_add_phone_and_role_to_users_table', 1),
(5, '2025_12_11_153810_create_san_bong_table', 1),
(6, '2025_12_11_154016_create_dat_san_table', 1),
(7, '2025_12_11_154208_create_news_table', 1),
(8, '2025_12_11_154655_create_settings_table', 2),
(9, '2025_12_16_050020_create_otps_table', 2),
(10, '2025_12_16_000001_create_otps_table', 3),
(11, '2025_12_16_000002_add_columns_to_otps_table', 4),
(12, '2025_12_18_000001_add_image_to_users_table', 5),
(13, '2025_12_19_150812_add_loai_san_to_san_bong_table', 6),
(14, '2025_12_19_161020_add_loai_san_column_to_san_bong_table', 7),
(15, '2025_12_19_161525_rename_loai_san_to_idloaisan_in_san_bong_table', 8),
(16, '2025_12_19_161938_create_loai_san_table', 9),
(17, '2025_12_19_162702_add_foreign_key_to_idloaisan_in_san_bong_table', 10),
(18, '2025_12_21_025347_drop_gia_gio_from_san_bong_table', 11),
(19, '2025_12_21_133055_update_trang_thai_enum_in_dat_san_table', 12),
(20, '2025_12_21_133605_rename_id_to_idsan_in_san_bong_table', 13),
(21, '2025_12_21_160000_add_columns_to_dat_san_table', 13),
(22, '2025_12_22_083637_create_news_table', 14),
(23, '2025_12_23_061538_create_tbl_chat_table', 15);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `summary` text NOT NULL,
  `content` longtext NOT NULL,
  `published_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `image`, `summary`, `content`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Giải Pickleball châu Á mở rộng (AOPC) 2024 lần đầu tiên được tổ chức tại Việt Nam', 'giai-pickleball-chau-a-mo-rong-aopc-2024-lan-dau-tien-duoc-to-chuc-tai-viet-nam', 'https://tdtt.gov.vn/Portals/0/EasyGalleryImages/1/34570/z5390210082803-b24cd0af03f19f59f85665fc03c7a51e-1714296683.jpg', 'Giải Pickleball châu Á (AOPC) 2024 thu hút hơn 500 vận động viên từ các quốc gia châu Á, mở rộng châu Mỹ, châu Âu, châu Úc tham gia tranh tài.', '<p>Những người đam m&ecirc; v&agrave; h&acirc;m mộ bộ m&ocirc;n Pickleball Việt Nam sẽ được tận mắt chứng kiến c&aacute;c trận đấu đỉnh cao khi giải Pickleball ch&acirc;u &Aacute; mở rộng 2024 (AOPC) được tổ chức tại c&acirc;u lạc bộ Kỳ H&ograve;a 2 (Quận 10 - TP.HCM) từ ng&agrave;y 30/4 đến 4/5 tới đ&acirc;y với nhiều nội dung như trung cấp, n&acirc;ng cao, mở rộng cho c&aacute;c lứa tuổi từ 19 đến 34, 35 đến 49 tuổi v&agrave; tr&ecirc;n 50 tuổi.</p>\r\n\r\n<p><img alt=\"\" src=\"https://tdtt.gov.vn/Portals/0/EasyGalleryImages/1/34570/z5390210082803-b24cd0af03f19f59f85665fc03c7a51e-1714296683.jpg\" /></p>\r\n\r\n<p>Tổng gi&aacute; trị giải thưởng 30,000 USD (khoảng 751 triệu đồng) kh&ocirc;ng chỉ l&agrave; nguồn động vi&ecirc;n cho c&aacute;c vận động vi&ecirc;n t&agrave;i năng m&agrave; c&ograve;n g&oacute;p phần v&agrave;o sự ph&aacute;t triển của bộ m&ocirc;n Pickleball.</p>\r\n\r\n<p>&Ocirc;ng Trương Quang Vũ - Gi&aacute;m đốc giải AOPC 2024 - chia sẻ:&nbsp;<em>&ldquo;Giải đấu quy tụ nhiều tay vợt tiềm năng tham dự thi đấu. Đ&acirc;y l&agrave; s&acirc;n chơi mang đến cho những người đam m&ecirc; v&agrave; y&ecirc;u mến bộ m&ocirc;n Pickleball c&oacute; điều kiện giao lưu, t&iacute;ch lũy kinh nghiệm v&agrave; n&acirc;ng cao tr&igrave;nh độ chuy&ecirc;n m&ocirc;n Pickleball th&ocirc;ng qua c&aacute;c giải đấu uy t&iacute;n&rdquo;.</em></p>\r\n\r\n<p>Ở giải đấu năm nay, Việt Nam với sự xuất hiện của những tay vợt tiềm năng như: Trịnh Linh Giang, Trương Vinh Hiển, Nguyễn Anh Thắng, Marchel Chan&hellip; c&ugrave;ng một số vận động vi&ecirc;n nước ngo&agrave;i như: Vanshik Kapadia (Ấn Độ), Kao Pei Chuan (Taiwan)&hellip;</p>\r\n\r\n<p><img alt=\"\" src=\"https://tdtt.gov.vn/Portals/0/EasyGalleryImages/1/34570/438223804-122112513356273851-2149426495891956228-n-1714296672.jpg\" /></p>\r\n\r\n<p>Pickleball l&agrave; bộ m&ocirc;n thể thao đang ph&aacute;t triển rất nhanh tr&ecirc;n thế giới v&agrave; cả Việt Nam. Ch&iacute;nh v&igrave; điều n&agrave;y, tập thể c&acirc;u lạc bộ Pickleball And Friends - Đơn vị tổ chức ch&iacute;nh thức của Giải Pickleball ch&acirc;u &Aacute; 2024 tại Việt Nam. Đồng thời, l&agrave; c&acirc;u lạc bộ chuy&ecirc;n nghiệp đầu ti&ecirc;n v&agrave; duy nhất tại Việt Nam được Hiệp hội Pickleball ch&acirc;u &Aacute; ch&iacute;nh thức c&ocirc;ng nhận đ&atilde; nỗ lực đem giải đấu về Việt Nam ph&aacute;t triển phong tr&agrave;o hoạt động thể dục thể thao cộng đồng n&oacute;i chung v&agrave; bộ m&ocirc;n Pickleball tại Việt Nam n&oacute;i ri&ecirc;ng, tạo cơ hội học hỏi từ c&aacute;c tay vợt nh&agrave; nghề tr&ecirc;n thế giới.</p>\r\n\r\n<p><strong>Lịch tr&igrave;nh tổ chức:</strong></p>\r\n\r\n<p>Ng&agrave;y 29/4 v&agrave; 5/5: Hội thảo trọng t&agrave;i AFP.</p>\r\n\r\n<p>Ng&agrave;y 30/4 đến 4/5: Khai mạc c&aacute;c trận thi đấu, trao giải.</p>\r\n\r\n<p>Ng&agrave;y 5/5: Hội thảo cấp chứng nhận giảng vi&ecirc;n IPTPA, Bế mạc.</p>', '2024-12-01', NULL, '2025-12-23 02:42:54'),
(2, 'Khánh thành 5 sân Pickleball mới', 'khanh-thanh-5-san-pickleball-moi', 'https://anthaiautoparts.com/wp-content/uploads/2024/06/14-1024x683.jpg', 'Khu thể thao mới được xây dựng đạt chuẩn thi đấu quốc tế.', 'Thông tin chi tiết về việc khánh thành 5 sân pickleball mới...', '2024-11-27', NULL, NULL),
(3, 'Lớp học Pickleball miễn phí', 'lop-hoc-pickleball-mien-phi', 'https://cdn.shopvnb.com/uploads/images/tin_tuc/hoc-pickleball-o-dau-1-1718592876.webp', 'Lớp học trải nghiệm miễn phí dành cho người mới.', 'Chi tiết lớp học miễn phí được tổ chức tại nhiều sân...', '2024-11-20', NULL, NULL),
(4, 'Phường đầu tiên ở TP.HCM cho phép xây tạm sân pickleball trên đất hoang hóa', 'phuong-dau-tien-o-tphcm-cho-phep-xay-tam-san-pickleball-tren-dat-hoang-hoa', 'https://images2.thanhnien.vn/528068263637045248/2025/12/22/fullsizerender-1-copy-4-1766376333081718283235.jpg', 'UBND phường Bình Trưng, TP.HCM đã ban hành kế hoạch tổ chức thực hiện đề án \"Chấp thuận về địa điểm, quy mô xây dựng công trình tạm phục vụ hoạt động thể dục thể thao, kinh doanh có thời hạn trên địa bàn phường Bình Trưng\".', '<p>Theo đ&oacute;, hiện UBND phường B&igrave;nh Trưng cho ph&eacute;p x&acirc;y dựng tạm c&ocirc;ng tr&igrave;nh thể dục thể thao như&nbsp;<a href=\"https://thanhnien.vn/phuong-an-khanh-ra-quan-cuong-che-san-pickleball-xay-dung-khong-phep-185251128163328328.htm\">s&acirc;n pickleball</a>, s&acirc;n b&oacute;ng đ&aacute;, s&acirc;n b&oacute;ng rổ, s&acirc;n cầu l&ocirc;ng, gym, thể h&igrave;nh&hellip; tr&ecirc;n đất trống, đất hoang h&oacute;a.</p>\r\n\r\n<p><a href=\"https://images2.thanhnien.vn/528068263637045248/2025/12/22/fullsizerender-1-copy-4-1766376333081718283235.jpg\" target=\"_blank\"><img alt=\"TP.HCM: Phường đầu tiên cho phép xây sân pickleball trên đất hoang hóa   - Ảnh 1.\" src=\"https://images2.thanhnien.vn/thumb_w/640/528068263637045248/2025/12/22/fullsizerender-1-copy-4-1766376333081718283235.jpg\" style=\"height:1500px; width:2000px\" /></a></p>\r\n\r\n<p>B&igrave;nh Trưng l&agrave; phường đầu ti&ecirc;n ở TP.HCM cho x&acirc;y s&acirc;n thể thao, trong đ&oacute; c&oacute; s&acirc;n pickleball tr&ecirc;n đất hoang h&oacute;a</p>\r\n\r\n<p>ẢNH: Đ&Igrave;NH SƠN</p>\r\n\r\n<p>&Ocirc;ng V&otilde; Quốc Trường, Ph&oacute; chủ tịch UBND phường B&igrave;nh Trưng được giao chịu tr&aacute;ch nhiệm tổ chức ban h&agrave;nh quy tr&igrave;nh tạm, thủ tục, hồ sơ đề &aacute;n. Tổ chức thẩm định, chấp thuận phương &aacute;n; tổ chức kiểm tra, gi&aacute;m s&aacute;t việc thực hiện của tổ chức, c&aacute; nh&acirc;n đảm bảo theo đề &aacute;n của UBND phường.</p>\r\n\r\n<p>Trước đ&oacute;, UBND phường B&igrave;nh Trưng đ&atilde; ban h&agrave;nh đề &aacute;n chấp thuận về địa điểm, quy m&ocirc; x&acirc;y dựng c&ocirc;ng tr&igrave;nh tạm phục vụ hoạt động thể dục thể thao, kinh doanh c&oacute; thời hạn tr&ecirc;n địa b&agrave;n phường.</p>\r\n\r\n<p>Theo đề &aacute;n, tổ chức, c&aacute; nh&acirc;n c&oacute;&nbsp;<a href=\"https://thanhnien.vn/khong-de-thien-tai-xoa-luon-quyen-su-dung-dat-185251009201122827.htm\">quyền sử dụng đất</a>&nbsp;hợp ph&aacute;p, c&oacute; địa chỉ kinh doanh tr&ecirc;n địa b&agrave;n phường, nội dung đăng k&yacute; kinh doanh ph&ugrave; hợp th&igrave; được xem x&eacute;t cho l&agrave;m c&ocirc;ng tr&igrave;nh tạm phục vụ c&aacute;c loại h&igrave;nh thể dục thể thao như s&acirc;n b&oacute;ng đ&aacute;, s&acirc;n b&oacute;ng rổ, s&acirc;n quần vợt, s&acirc;n cầu l&ocirc;ng, s&acirc;n pickleball, s&acirc;n tập golf, b&oacute;ng b&agrave;n, gym, thể h&igrave;nh&hellip; với quy m&ocirc; diện t&iacute;ch đất thuộc quyền quản l&yacute;, sử dụng.</p>\r\n\r\n<p>Thời hạn tồn tại c&ocirc;ng tr&igrave;nh t&ugrave;y v&agrave;o quy m&ocirc;, mức độ, t&iacute;nh chất của hoạt động thể dục thể thao từ 1 - 24 th&aacute;ng. Nếu c&oacute; thay đổi về quy định ph&aacute;p luật li&ecirc;n quan x&acirc;y dựng c&ocirc;ng tr&igrave;nh tạm th&igrave; chủ đầu tư phải th&aacute;o dỡ c&ocirc;ng tr&igrave;nh kh&ocirc;ng điều kiện v&agrave; ho&agrave;n trả mặt bằng như cũ.</p>\r\n\r\n<p>Chủ đầu tư phải cam kết thực hiện th&aacute;o dỡ ngay, kh&ocirc;ng điều kiện c&ocirc;ng tr&igrave;nh tạm theo y&ecirc;u cầu của địa phương nếu c&oacute; ph&aacute;t sinh tranh chấp, lấn chiếm hoặc kh&ocirc;ng đảm bảo về vệ sinh m&ocirc;i trường, bảo vệ m&ocirc;i trường, an ninh trật tự, ph&ograve;ng ch&aacute;y chữa ch&aacute;y&hellip;</p>\r\n\r\n<p><a href=\"https://images2.thanhnien.vn/528068263637045248/2025/12/22/img5082-1766376634302703954143.jpg\" target=\"_blank\"><img alt=\"TP.HCM: Phường đầu tiên cho phép xây sân pickleball trên đất hoang hóa   - Ảnh 2.\" src=\"https://images2.thanhnien.vn/thumb_w/640/528068263637045248/2025/12/22/img5082-1766376634302703954143.jpg\" style=\"height:720px; width:960px\" /></a></p>\r\n\r\n<p>Việc cho x&acirc;y s&acirc;n thể thao tr&ecirc;n đất trống nhằm khai th&aacute;c, sử dụng hiệu quả nguồn lực đất đai</p>\r\n\r\n<p>ẢNH: Đ&Igrave;NH SƠN</p>\r\n\r\n<p>Phường B&igrave;nh Trưng c&oacute; 1.482 ha đất phần lớn được quy hoạch: đất nh&oacute;m nh&agrave; ở, đất c&ocirc;ng tr&igrave;nh hạ tầng x&atilde; hội, đất c&ocirc;ng tr&igrave;nh hạ tầng kỹ thuật, đất sử dụng hỗn hợp đa chức năng.</p>\r\n\r\n<p>Qua r&agrave; so&aacute;t, hiện c&oacute; khoảng 58 khu đất dự &aacute;n để trống, với tổng diện t&iacute;ch khoảng 170 ha hoang h&oacute;a, g&acirc;y l&atilde;ng ph&iacute;, trong bối cảnh thị gi&aacute;&nbsp;<a href=\"https://thanhnien.vn/cap-so-hong-lan-dau-de-nghi-giao-ve-chi-nhanh-van-phong-dang-ky-dat-dai-185251219145028615.htm\">đất đai</a>&nbsp;tại phường B&igrave;nh Trưng ở mức cao.</p>\r\n\r\n<p>B&ecirc;n cạnh đ&oacute;, đất của người d&acirc;n sử dụng cũng c&ograve;n bỏ trống, chưa x&acirc;y dựng do vướng quy hoạch, nằm trong c&aacute;c dự &aacute;n chưa được bồi thường, chưa ho&agrave;n thiện ph&aacute;p l&yacute; sử dụng đất&hellip;</p>\r\n\r\n<p>V&igrave; vậy, để tr&aacute;nh việc san lấp, x&acirc;y dựng kh&ocirc;ng ph&eacute;p, ph&aacute;t sinh c&aacute;c vấn đề phức tạp về trật tự x&acirc;y dựng, vệ sinh m&ocirc;i trường, tăng th&ecirc;m kh&ocirc;ng gian luyện tập thể dục thể thao, n&acirc;ng cao sức khỏe người d&acirc;n... phường B&igrave;nh Trưng cho ph&eacute;p x&acirc;y dựng c&ocirc;ng tr&igrave;nh tạm nhằm khai th&aacute;c, sử dụng hiệu quả nguồn lực đất đai, t&agrave;i nguy&ecirc;n, chống l&atilde;ng ph&iacute;...</p>', '2025-12-22', '2025-12-22 02:27:58', '2025-12-22 02:53:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp_code` varchar(255) NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `otps`
--

INSERT INTO `otps` (`id`, `email`, `otp_code`, `expires_at`, `used`, `created_at`, `updated_at`) VALUES
(1, 'test@example.com', '$2y$12$QMzr8OuipYordMiyWJ9J4OuJWpHAdBW4pWTTWmzLX/M/vIBEQuK1i', '2025-12-16 03:04:10', 0, '2025-12-16 02:59:10', '2025-12-16 02:59:10'),
(2, 'manhquyenvipvo@gmail.com', '$2y$12$85Ejj5HRCwIksrB8li1Cl./KZjYuUSTwi3V1OUZSGel.NREs7EosC', '2025-12-16 03:24:27', 1, '2025-12-16 03:01:46', '2025-12-16 03:20:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_bong`
--

CREATE TABLE `san_bong` (
  `idsan` bigint(20) UNSIGNED NOT NULL,
  `ten_san` varchar(255) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `trang_thai` enum('con_trong','bao_tri') NOT NULL DEFAULT 'con_trong',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `idloaisan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_bong`
--

INSERT INTO `san_bong` (`idsan`, `ten_san`, `mo_ta`, `hinh_anh`, `trang_thai`, `created_at`, `updated_at`, `idloaisan`) VALUES
(1, 'Sân Pickleball Đối Kháng A1 1vs1', 'Sân Pickleball đạt chuẩn thi đấu, mặt sân sạch sẽ, thoáng mát, có đèn chiếu sáng buổi tối. Phù hợp cho tập luyện và thi đấu phong trào, có khu vực nghỉ ngơi và gửi xe miễn phí.', 'https://cdn.shopvnb.com/uploads/images/tin_tuc/san-pickleball-da-nang-1-1719003403.webp', 'con_trong', '2025-12-19 04:08:56', '2025-12-19 04:30:04', '1'),
(2, 'Sân Pickleball Đôi A1 2vs2', 'Sân đấu chuẩn quốc tế', 'https://cdn.chiaki.vn/unsafe/0x480/left/top/smart/filters:quality(75)/https://chiaki.vn/upload/news/content/2024/12/pickleball-tai-da-nang-jpg-1733371855-05122024111055.jpg', 'con_trong', '2025-12-19 04:28:12', '2025-12-19 04:29:48', '1'),
(3, 'Sân Pickleball Đôi B1 2vs2', 'Sân Chuẩn Quốc Tế', 'https://cdn.chiaki.vn/unsafe/0x480/left/top/smart/filters:quality(75)/https://chiaki.vn/upload/news/content/2024/12/san-pickleball-tuyen-son-jpg-1733371299-05122024110139.jpg', 'con_trong', '2025-12-19 04:29:35', '2025-12-19 04:29:35', '2'),
(4, 'Sân Pickleball Đôi B1 1vs1', 'Sân Chuẩn Quốc Tế', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-yzZ7SR4k0-0D40TXB12TBKGnlOeO05aDKQ&s', 'con_trong', '2025-12-19 07:44:22', '2025-12-19 07:44:22', '2'),
(5, 'Sân Pickleball C1 Đối Kháng 1vs1', 'Sân Sạch, Đẹp', 'https://cdn.shopvnb.com/uploads/images/tin_tuc/san-pickleball-fit-fun-8-1720657242.webp', 'con_trong', '2025-12-19 07:46:57', '2025-12-20 20:56:07', '3'),
(6, 'Sân Pickleball C1 Đôi 2vs2', 'Sân Chuẩn Quốc Tế', 'https://sukavietnam.com/wp-content/uploads/2024/09/sukavietnam.com-hinh-anh-mau-san-pickleball-dep-7.webp', 'con_trong', '2025-12-20 20:53:20', '2025-12-20 20:56:20', '3'),
(7, 'Sân Pickleball A2 Đối Kháng 1vs1', 'Sân Chuẩn Quốc Tế', 'https://www.myuc.vn/uploads/products/2023/03/28/thi_cong_san_pickleball_tren_nen_xi_mang_nen_nhua_myuc_3.jpg', 'con_trong', '2025-12-20 21:05:55', '2025-12-20 21:05:55', '1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('giujTrEKudCw8EgWiCEmSl2UPB456KdmzM9kUZyG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYWgxMnBCWG9DejB0VjU4R3F1b2tOT2o0c2F5djBVa3haSGR0UUdQNyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly9xdWFubHlzYW5kYi50ZXN0OjgwMDAvYWRtaW4vbmV3cyI7czo1OiJyb3V0ZSI7czoxNjoiYWRtaW4ubmV3cy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1766482975),
('tLgwKgG2WGaUdHjL4eAZEQTce6iSC7VQiDab13rL', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWGwzNWVGT2E5VTIxbnZkQnQ1QUJYbWtaVXNrdjFtZFhQb1k5Y3BtVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9saWVuLWhlIjtzOjU6InJvdXRlIjtzOjc6ImxpZW4taGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1766486709);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'gio_mo_cua', '05:00', '2025-12-19 01:56:54', '2025-12-19 01:56:54'),
(2, 'hotline', '0367964072', '2025-12-19 01:56:54', '2025-12-19 01:56:54'),
(3, 'facebook', 'https://www.facebook.com/thanh.vo.610063', '2025-12-19 01:56:54', '2025-12-19 01:56:54'),
(4, 'zalo', '0367964072', '2025-12-19 01:56:54', '2025-12-19 01:56:54'),
(5, 'dia_chi', '143 Nguyễn Lương Bằng - Liên Chiểu - Đà Nẵng', '2025-12-19 01:56:54', '2025-12-19 01:56:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_chat`
--

CREATE TABLE `tbl_chat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sender` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_chat`
--

INSERT INTO `tbl_chat` (`id`, `user_id`, `sender`, `message`, `created_at`, `updated_at`) VALUES
(1, 3, 'user', 'alo', '2025-12-23 00:51:19', '2025-12-23 00:51:19'),
(2, 3, 'admin', 'helo', '2025-12-23 02:14:06', '2025-12-23 02:14:06'),
(3, 3, 'admin', 'dfdf', '2025-12-23 02:39:02', '2025-12-23 02:39:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` enum('viewer','user','admin') NOT NULL DEFAULT 'viewer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `image`, `role`) VALUES
(1, 'Administrator', 'admin@example.com', NULL, '$2y$12$sAvcxrWb4/igWHpR3G6BHeJkoXFywQcCJQwBhnY.d49LEGeEOUrYO', 'qwzlg9RQohP8sUOUR8fJMu411bW1CDknYPrTtm4N1xZzj2pcDTZWv4et38Nv', '2025-12-14 20:48:05', '2025-12-22 09:23:51', '0123456789', 'anh10.png', 'admin'),
(2, 'User', 'user@example.com', NULL, '$2y$12$9b5g05eHx1XyJZp6geO0LOWYQ0auSnPEj9.GwjhO4DJnUcRWl14h.', NULL, '2025-12-14 20:48:06', '2025-12-14 20:48:06', '0987654321', NULL, 'user'),
(3, 'Võ Văn Thành', 'manhquyenvipvo@gmail.com', NULL, '$2y$12$sAvcxrWb4/igWHpR3G6BHeJkoXFywQcCJQwBhnY.d49LEGeEOUrYO', 'eOuCHOYVcLxz8QiwWyLrk3nWiPXAXGzWmgSa5vspy7vuLqxF6KSDEHw0AkyT', '2025-12-16 03:20:57', '2025-12-19 00:38:12', '0367964072', 'anh10.png', 'user');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `dat_san`
--
ALTER TABLE `dat_san`
  ADD PRIMARY KEY (`iddatsan`),
  ADD KEY `dat_san_san_id_foreign` (`san_id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `lien_he`
--
ALTER TABLE `lien_he`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `loai_san`
--
ALTER TABLE `loai_san`
  ADD PRIMARY KEY (`idloaisan`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otps_email_index` (`email`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `san_bong`
--
ALTER TABLE `san_bong`
  ADD PRIMARY KEY (`idsan`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Chỉ mục cho bảng `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_chat_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `dat_san`
--
ALTER TABLE `dat_san`
  MODIFY `iddatsan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lien_he`
--
ALTER TABLE `lien_he`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `loai_san`
--
ALTER TABLE `loai_san`
  MODIFY `idloaisan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `san_bong`
--
ALTER TABLE `san_bong`
  MODIFY `idsan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `tbl_chat`
--
ALTER TABLE `tbl_chat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `dat_san`
--
ALTER TABLE `dat_san`
  ADD CONSTRAINT `dat_san_san_id_foreign` FOREIGN KEY (`san_id`) REFERENCES `san_bong` (`idsan`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD CONSTRAINT `tbl_chat_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
