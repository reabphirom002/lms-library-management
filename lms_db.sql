
-- ============================================================
-- Database: lms_db
-- Library Management System (Full Clean Dump)
-- MariaDB 10.4+
-- Original data preserved
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. DROP OLD DATABASE
-- WARNING: This deletes all existing data in lms_db.
-- ------------------------------------------------------------

DROP DATABASE IF EXISTS `lms_db`;

-- ------------------------------------------------------------
-- 2. CREATE DATABASE
-- ------------------------------------------------------------

CREATE DATABASE `lms_db`
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `lms_db`;

START TRANSACTION;

-- ============================================================
-- 3. TABLE: books
-- ============================================================

CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `available_quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `isbn` (`isbn`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

INSERT INTO `books`
(`id`, `title`, `author`, `isbn`, `quantity`, `available_quantity`, `created_at`)
VALUES
(1, 'ប្រវត្តិសាស្ត្រកម្ពុជា', 'ដេវីត ឆាណ្ឌល័រ', '978-616-565-585-8', 5, 5, '2025-09-05 21:00:54'),
(2, 'The Pragmatic Programmer', 'David Thomas', '978-0201616224', 3, 3, '2025-09-05 21:00:54'),
(5, 'Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 2, 2, '2025-09-05 21:00:54'),
(6, 'Design Patterns', 'Erich Gamma', '978-0201633610', 3, 3, '2025-09-05 21:00:54'),
(8, 'វេយ្យាករណ៍ភាសាខ្មែរ', 'ឃឹន សុខ', '978-999-6-34-567-8', 8, 8, '2025-09-05 21:00:54'),
(21, 'កុលាប​ប៉ៃលិន', 'ញ៉ុក ថែម', '978-992-4-90-111-1', 10, 10, '2025-09-05 23:09:17'),
(22, 'ទុំទាវ', 'ព្រះ​បទុមត្ថេ​រ​សោម', '978-992-4-90-222-2', 8, 7, '2025-09-05 23:09:17'),
(23, 'Atomic Habits', 'James Clear', '978-0735211292', 12, 12, '2025-09-05 23:09:17'),
(44, 'The Alchemist', 'Paulo Coelho', '978-0062315007', 10, 10, '2025-09-05 23:09:17'),
(57, 'The Art of War', 'Sun Tzu', '978-1599869773', 10, 10, '2025-09-05 23:09:17');

-- ============================================================
-- 4. TABLE: members
-- ============================================================

CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `join_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

INSERT INTO `members`
(`id`, `name`, `email`, `phone`, `join_date`, `created_at`)
VALUES
(1, 'សុខ វាសនា', 'sok.veasna@example.com', '012345678', '2023-01-15', '2025-09-05 23:10:18'),
(2, 'ជា ចាន់ថា', 'chea.chantha@example.com', '098765432', '2023-02-20', '2025-09-05 23:10:18'),
(3, 'លី ពិសិដ្ឋ', 'ly.piseth@example.com', '011223344', '2023-03-05', '2025-09-05 23:10:18'),
(4, 'ហេង សុភាព', 'heng.sopheap@example.com', '099887766', '2023-04-11', '2025-09-05 23:10:18');

-- ============================================================
-- 5. TABLE: borrows
-- ============================================================

CREATE TABLE `borrows` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `book_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('borrowed','returned') NOT NULL DEFAULT 'borrowed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `book_id` (`book_id`),
  KEY `member_id` (`member_id`),
  CONSTRAINT `borrows_ibfk_1`
    FOREIGN KEY (`book_id`)
    REFERENCES `books` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `borrows_ibfk_2`
    FOREIGN KEY (`member_id`)
    REFERENCES `members` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

INSERT INTO `borrows`
(`id`, `book_id`, `member_id`, `borrow_date`, `due_date`, `return_date`, `status`, `created_at`)
VALUES
(1, 22, 1, '2025-08-01', '2025-08-15', NULL, 'borrowed', '2025-09-05 23:13:24'),
(2, 1, 2, '2025-08-10', '2025-08-24', '2025-08-20', 'returned', '2025-09-05 23:13:24');

-- ============================================================
-- 6. TABLE: users (Admin Authentication)
-- ============================================================

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Admin Account
-- Username: admin
-- Password: admin123
-- ------------------------------------------------------------

INSERT INTO `users`
(`id`, `username`, `password`, `created_at`)
VALUES
(1, 'admin', '$2y$10$BtysecnvHhWxmfDbFNemsevWTp8D/NiuAbSKOLL6z.x4xKLTF/x/i', current_timestamp());

-- ============================================================
-- 7. RESET AUTO_INCREMENT
-- ============================================================

ALTER TABLE `books` AUTO_INCREMENT = 58;
ALTER TABLE `members` AUTO_INCREMENT = 5;
ALTER TABLE `borrows` AUTO_INCREMENT = 3;
ALTER TABLE `users` AUTO_INCREMENT = 2;

-- ============================================================
-- 8. FINISH
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;

COMMIT;

-- ============================================================
-- END OF SQL
-- ============================================================
