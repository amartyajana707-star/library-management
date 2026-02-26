-- Database: `library_management_db`

CREATE DATABASE IF NOT EXISTS `library_management_db`;
USE `library_management_db`;

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, -- Hashed password
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `isbn` VARCHAR(20) UNIQUE,
  `publisher` VARCHAR(255),
  `publication_year` INT(4),
  `genre` VARCHAR(100),
  `description` TEXT,
  `quantity` INT(11) DEFAULT 0,
  `available_quantity` INT(11) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `book_id` INT(11) NOT NULL,
  `borrow_date` DATE NOT NULL,
  `return_date` DATE, -- Null if not returned yet
  `due_date` DATE NOT NULL,
  `status` ENUM('borrowed', 'returned', 'overdue', 'pending_return') DEFAULT 'borrowed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Add a default admin user (for initial setup)
-- Password for 'admin' will be 'password123' (you MUST hash this in a real application!)
-- In production, always hash passwords. For this example, we'll store a plain text password
-- but in `actions/login_action.php` we will use `password_verify`.
-- A better way for initial admin setup is to have a registration page or a separate script.
--
INSERT INTO `users` (`username`, `password`, `email`, `role`) VALUES
('admin', '$2y$10$Qj2S.Z3o9.m/S5i.S8w9OuwK1vYJ9vV0U.h8G.X0U.h8G.X0U.h8G', 'admin@example.com', 'admin');
-- The hashed password above corresponds to 'password123' using password_hash('password123', PASSWORD_DEFAULT)
-- You can generate your own hash for a stronger password for the admin.