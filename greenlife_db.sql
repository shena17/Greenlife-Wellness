--
-- Database: `greenlife_db`
--
CREATE DATABASE IF NOT EXISTS `greenlife_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `greenlife_db`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('client', 'therapist', 'admin') NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--
CREATE TABLE `services` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `image_url` VARCHAR(255) DEFAULT 'service-default.jpg',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `therapist_profiles`
--
CREATE TABLE `therapist_profiles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `specialties` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--
CREATE TABLE `appointments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `therapist_id` INT(11) NOT NULL,
  `service_id` INT(11) NOT NULL,
  `appointment_datetime` DATETIME NOT NULL,
  `status` ENUM('scheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`therapist_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payments` (Mock Payments)
--
CREATE TABLE `payments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` INT(11) NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `payment_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `transaction_id` VARCHAR(100) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Completed',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--
CREATE TABLE `inquiries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `response` TEXT DEFAULT NULL,
  `status` ENUM('submitted', 'answered') NOT NULL DEFAULT 'submitted',
  `assigned_to_therapist_id` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_to_therapist_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--
CREATE TABLE `articles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `author_id` INT(11) NOT NULL,
  `published_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
--
-- INSERTING SAMPLE DATA
--
-- --------------------------------------------------------

-- Sample Users (Password is 'password123' for all, hashed with BCRYPT)
INSERT INTO `users` (`full_name`, `email`, `password_hash`, `role`) VALUES
('Admin User', 'admin@greenlife.com', '$2y$10$y5ImxL9A8jL3l/p84tqys.W3zH6sP6K2c7qS0A/6D2rV8e.W9z.a6', 'admin'),
('Dr. Anura Perera', 'anura.p@greenlife.com', '$2y$10$y5ImxL9A8jL3l/p84tqys.W3zH6sP6K2c7qS0A/6D2rV8e.W9z.a6', 'therapist'),
('Jane Doe', 'jane.doe@email.com', '$2y$10$y5ImxL9A8jL3l/p84tqys.W3zH6sP6K2c7qS0A/6D2rV8e.W9z.a6', 'client');

-- Sample Therapist Profile
INSERT INTO `therapist_profiles` (`user_id`, `specialties`, `bio`) VALUES
(2, 'Ayurveda, Yoga', 'A certified Ayurvedic practitioner with over 10 years of experience in holistic healing.');

-- Sample Services
INSERT INTO `services` (`name`, `description`, `price`, `image_url`) VALUES
('Ayurvedic Therapy', 'A comprehensive traditional healing session for deep relaxation.', 7500.00, 'service-therapy.jpg'),
('Yoga & Meditation', 'A one-hour guided session for all skill levels to harmonize mind and body.', 2500.00, 'service-yoga.jpg'),
('Nutrition Consultation', 'Personalized diet plans and guidance for a healthy lifestyle.', 5000.00, 'service-nutrition.jpg');

-- Sample Article
INSERT INTO `articles` (`title`, `content`, `author_id`) VALUES
('The Benefits of Morning Meditation', 'Starting your day with meditation can improve focus, reduce stress, and set a positive tone for the hours ahead. This article explores simple techniques to incorporate this powerful practice into your daily routine.', 1);

-- Sample Appointment
INSERT INTO `appointments` (`client_id`, `therapist_id`, `service_id`, `appointment_datetime`, `status`) VALUES
(3, 2, 1, '2024-06-15 10:00:00', 'scheduled');

-- Sample Inquiry
INSERT INTO `inquiries` (`client_id`, `subject`, `message`, `status`, `assigned_to_therapist_id`) VALUES
(3, 'Question about Yoga', 'Is the yoga class suitable for absolute beginners with no prior experience?', 'submitted', 2);