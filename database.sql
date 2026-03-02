-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS cpall_scholarship CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpall_scholarship;

-- ตารางผู้ใช้งานระบบ (Admin / Staff)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ตารางข้อมูลนักศึกษา (ใช้สำหรับ Login เข้าสู่ระบบ)
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_code` varchar(20) NOT NULL, /* รหัสนักศึกษา (Username) */
  `password` varchar(255) NOT NULL, /* รหัสผ่านที่เข้ารหัสแล้ว */
  `prefix_name` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_code` (`student_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ตารางการจัดการสัญญาที่นักศึกษาส่งเข้ามา
CREATE TABLE IF NOT EXISTS `contracts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `form1_data` text DEFAULT NULL, /* ข้อมูลสัญญาฉบับที่ 1 (เก็บเป็น JSON String สะดวกกับการเพิ่มลดช่อง) */
  `form2_data` text DEFAULT NULL, /* ข้อมูลสัญญาฉบับที่ 2 */
  `form3_data` text DEFAULT NULL, /* ข้อมูลสัญญาฉบับที่ 3 */
  `is_accepted` tinyint(1) DEFAULT 0, /* กดยอมรับข้อตกลงแล้ว 1=ยอมรับ */
  `status` enum('draft', 'submitted', 'reviewing', 'approved', 'rejected') NOT NULL DEFAULT 'draft',
  `submitted_at` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- เพิ่มข้อมูลผู้ใช้เริ่มต้น (Admin) รหัสผ่าน 123456
INSERT INTO `users` (`username`, `password`, `full_name`, `role`) VALUES 
('admin', '123456', 'ผู้ดูแลระบบสูงสุด', 'admin');
