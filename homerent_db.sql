-- HomeRent database. Import this file in phpMyAdmin on a new installation.
-- If you already have an older HomeRent database, import upgrade.sql instead.
-- Every person, home, message and review below is a sample. All demo accounts use the password: password123

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET time_zone = "+06:00";

CREATE DATABASE IF NOT EXISTS `homerent_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `homerent_db`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `nid` varchar(20) NOT NULL,
  `user_type` enum('owner','renter','admin') NOT NULL,
  `nid_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `reset_hash` char(64) DEFAULT NULL COMMENT 'one-time link for a new password',
  `reset_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `tried_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `properties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `owner_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `bedrooms` int(3) NOT NULL,
  `bathrooms` int(3) NOT NULL,
  `area_sqft` int(5) NOT NULL,
  `description` text DEFAULT NULL,
  `furnished` enum('furnished','unfurnished','semi-furnished') NOT NULL DEFAULT 'unfurnished',
  `amenities` varchar(255) DEFAULT NULL COMMENT 'Comma-separated values',
  `image_url` varchar(255) NOT NULL COMMENT 'cover photo',
  `status` enum('listed','occupied','unlisted') NOT NULL DEFAULT 'listed',
  `available_from` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  KEY `status` (`status`,`price`),
  CONSTRAINT `properties_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`),
  CONSTRAINT `images_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `viewings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `renter_id` int(11) NOT NULL,
  `visit_at` datetime NOT NULL,
  `status` enum('pending','confirmed','declined','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`),
  KEY `renter_id` (`renter_id`),
  CONSTRAINT `viewings_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `viewings_renter` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rental_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `renter_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`),
  KEY `renter_id` (`renter_id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `rental_applications_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_applications_ibfk_2` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_applications_ibfk_3` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_property` (`user_id`,`property_id`),
  KEY `property_id` (`property_id`),
  CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`),
  CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`),
  CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `renter_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL COMMENT 'Rating from 1 to 5',
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`),
  KEY `renter_id` (`renter_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`),
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `renter_ratings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `renter_id` int(11) NOT NULL COMMENT 'The user being rated',
  `owner_id` int(11) NOT NULL COMMENT 'The user leaving the rating',
  `property_id` int(11) NOT NULL COMMENT 'The context of the tenancy',
  `rating` tinyint(4) NOT NULL COMMENT 'Rating from 1 to 5',
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_rating_per_tenancy` (`owner_id`,`renter_id`,`property_id`),
  KEY `renter_id` (`renter_id`),
  KEY `property_id` (`property_id`),
  CONSTRAINT `renter_ratings_ibfk_1` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `renter_ratings_ibfk_2` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `renter_ratings_ibfk_3` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `nid`, `user_type`, `nid_verified`, `created_at`) VALUES
(1, 'Demo Owner', 'owner@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01711111111', '19901234567890123', 'owner', 1, NOW() - INTERVAL 400 DAY),
(2, 'Demo Renter', 'renter@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01722222222', '1990123456', 'renter', 1, NOW() - INTERVAL 120 DAY),
(3, 'Demo Admin', 'admin@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01733333333', '1990123457', 'admin', 1, NOW() - INTERVAL 500 DAY),
(4, 'Nadia Sample', 'nadia@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01744444444', '1990123458', 'renter', 1, NOW() - INTERVAL 300 DAY),
(5, 'Tanvir Sample', 'tanvir@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01755555555', '1990123459', 'renter', 1, NOW() - INTERVAL 260 DAY),
(6, 'Salma Sample', 'salma@demo.com', '$2y$10$k5i./JOo9g/wJ3xYytO8QOqQPR8gMuS/wEEoE3xKmuvoLo6ZsfIoi', '01766666666', '1990123460', 'owner', 1, NOW() - INTERVAL 350 DAY);

INSERT INTO `properties` (`id`, `owner_id`, `title`, `address`, `city`, `price`, `bedrooms`, `bathrooms`, `area_sqft`, `description`, `furnished`, `amenities`, `image_url`, `status`, `available_from`, `created_at`) VALUES
(1, 1, 'Modern Apartment in Gulshan', 'House 123, Road 45, Gulshan 2', 'Dhaka', 45000.00, 3, 2, 1500, 'Corner flat on the sixth floor with a long living room that opens onto the balcony. The kitchen was redone last year and all three bedrooms have built-in wardrobes.\n\nThe building has two lifts, a guard day and night, and one covered parking space for this flat.', 'semi-furnished', 'Two lifts, Generator, Covered parking, Gas line, Guard, Balcony', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c', 'listed', NULL, NOW() - INTERVAL 10 DAY),
(2, 1, 'Spacious Family Home', '456 Avenue, Banani', 'Dhaka', 90000.00, 4, 4, 2200, 'A full floor with windows on three sides. Four bedrooms, each with its own bathroom, a family lounge, and a separate room for help.\n\nSchools and Banani bazaar are a short walk away.', 'furnished', 'Lift, Generator, Two parking spaces, Gas line, Roof garden, CCTV', 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c', 'listed', NULL, NOW() - INTERVAL 11 DAY),
(3, 1, 'Luxury Villa with Garden', '789 Lake Drive, Baridhara', 'Dhaka', 250000.00, 5, 5, 4500, 'A two-storey house on its own plot with a pool, a lawn and staff rooms behind the garage. Quiet diplomatic street.', 'furnished', 'Pool, Garden, Garage, Generator, Staff rooms, Guard', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9', 'listed', NULL, NOW() - INTERVAL 12 DAY),
(4, 1, 'Cozy Studio Apartment', '101 Green Road, Dhanmondi', 'Dhaka', 25000.00, 1, 1, 800, 'One bright room with a sleeping corner, a small kitchen and a lot of plants if you want to keep them. Good for one person or a couple.', 'semi-furnished', 'Lift, Gas line, Wifi ready, Roof access', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688', 'listed', NULL, NOW() - INTERVAL 6 DAY),
(5, 6, 'Lakeside Flat on Road 8A', 'House 32, Road 8A, Dhanmondi', 'Dhaka', 55000.00, 3, 3, 1650, 'Third floor, facing the lake. You can hear the walkers at six in the morning and almost nothing after ten at night.\n\nThe living room gets sun until noon.', 'semi-furnished', 'Lift, Generator, Parking, Gas line, Lake view, Balcony', 'https://images.unsplash.com/photo-1493809842364-78817add7ffb', 'listed', NULL, NOW() - INTERVAL 7 DAY),
(6, 6, 'Two-Bedroom Near the Metro', 'Block C, Section 11, Mirpur', 'Dhaka', 18500.00, 2, 2, 920, 'Six minutes on foot to Mirpur 11 metro station. Newly painted, tiled floors, and a balcony wide enough for two chairs.', 'unfurnished', 'Lift, Generator for lift and lights, Gas line, Balcony', 'https://images.unsplash.com/photo-1513694203232-719a280e022f', 'listed', NULL, NOW() - INTERVAL 8 DAY),
(7, 6, 'Sunny Top Floor with a Roof', 'House 9, Road 14, Sector 7, Uttara', 'Dhaka', 38000.00, 3, 2, 1450, 'The top floor, with your own stairs to half of the roof. There is a water point there for plants.', 'unfurnished', 'Lift, Generator, Parking, Gas line, Private roof', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0', 'listed', NULL, NOW() - INTERVAL 9 DAY),
(8, 6, 'Quiet Flat by the School Lane', 'House 5, Road 3, Block D, Bashundhara', 'Dhaka', 32000.00, 3, 2, 1380, 'Second floor on a lane without through traffic. Two of the bedrooms face the garden of the house next door.', 'unfurnished', 'Lift, Generator, Parking, Guard, CCTV', 'https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e', 'listed', NULL, NOW() - INTERVAL 13 DAY),
(9, 1, 'Designer Loft with a Long Table', 'House 71, Road 11, Banani', 'Dhaka', 120000.00, 2, 2, 1700, 'An open room with high ceilings, a dining table for ten and a kitchen made for cooking with friends.', 'furnished', 'Lift, Generator, Parking, Air conditioning, Dishwasher', 'https://images.unsplash.com/photo-1554995207-c18c203602cb', 'listed', NULL, NOW() - INTERVAL 14 DAY),
(10, 6, 'First Home for Two', '12/3 Tajmahal Road, Mohammadpur', 'Dhaka', 16000.00, 2, 1, 750, 'A simple two-room flat on the fourth floor. No lift, so the rent is lower. The market is at the end of the road.', 'unfurnished', 'Gas line, Water tank, Balcony', 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92', 'listed', NULL, NOW() - INTERVAL 5 DAY),
(11, 6, 'Blue Sofa, Oak Floor', 'House 18, Road 6, Dhanmondi', 'Dhaka', 62000.00, 3, 2, 1600, 'Rented with everything in the photos, from the sofa to the washing machine. Free from the start of next month.', 'furnished', 'Lift, Generator, Parking, Washing machine, Wifi ready, Air conditioning', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267', 'listed', LAST_DAY(CURDATE()) + INTERVAL 1 DAY, NOW() - INTERVAL 15 DAY),
(12, 1, 'Garden House with a Studio', 'House 4, Road 2, Baridhara', 'Dhaka', 180000.00, 4, 4, 3800, 'A brick and timber house around an old rain tree. The studio beside the gate has its own entrance and suits an office.', 'semi-furnished', 'Garden, Garage, Studio, Generator, Guard', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c', 'listed', NULL, NOW() - INTERVAL 16 DAY),
(13, 6, 'Family Flat Near the Park', 'House 27, Road 12, Sector 4, Uttara', 'Dhaka', 29000.00, 3, 2, 1250, 'Sector 4 park is across the road. The flat has cross-ventilation, so you will use the fan less than you think.', 'unfurnished', 'Lift, Generator, Parking, Gas line', 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2', 'listed', NULL, NOW() - INTERVAL 17 DAY),
(14, 1, 'Yellow Chair Studio', 'House 88, Road 27, Gulshan 1', 'Dhaka', 35000.00, 1, 1, 650, 'A furnished studio for one person, five minutes from Gulshan 1 circle.', 'furnished', 'Lift, Generator, Air conditioning, Wifi ready', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7', 'occupied', NULL, NOW() - INTERVAL 20 DAY);

INSERT INTO `property_images` (`property_id`, `url`) VALUES
(1, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c'),
(1, 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0'),
(1, 'https://images.unsplash.com/photo-1484154218962-a197022b5858'),
(1, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a'),
(2, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c'),
(2, 'https://images.unsplash.com/photo-1540518614846-7eded433c457'),
(2, 'https://images.unsplash.com/photo-1556911220-bff31c812dba'),
(2, 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14'),
(3, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9'),
(3, 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea'),
(3, 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0'),
(3, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a'),
(3, 'https://images.unsplash.com/photo-1484154218962-a197022b5858'),
(4, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688'),
(4, 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14'),
(4, 'https://images.unsplash.com/photo-1556911220-bff31c812dba'),
(5, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb'),
(5, 'https://images.unsplash.com/photo-1600607687644-c7171b42498f'),
(5, 'https://images.unsplash.com/photo-1484154218962-a197022b5858'),
(6, 'https://images.unsplash.com/photo-1513694203232-719a280e022f'),
(6, 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14'),
(7, 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0'),
(7, 'https://images.unsplash.com/photo-1600607687644-c7171b42498f'),
(7, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a'),
(8, 'https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e'),
(8, 'https://images.unsplash.com/photo-1505691938895-1758d7feb511'),
(8, 'https://images.unsplash.com/photo-1556911220-bff31c812dba'),
(9, 'https://images.unsplash.com/photo-1554995207-c18c203602cb'),
(9, 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0'),
(9, 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0'),
(10, 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92'),
(10, 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14'),
(11, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267'),
(11, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb'),
(11, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a'),
(11, 'https://images.unsplash.com/photo-1556911220-bff31c812dba'),
(12, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c'),
(12, 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6'),
(12, 'https://images.unsplash.com/photo-1540518614846-7eded433c457'),
(12, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a'),
(13, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2'),
(13, 'https://images.unsplash.com/photo-1540518614846-7eded433c457'),
(13, 'https://images.unsplash.com/photo-1484154218962-a197022b5858'),
(14, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7'),
(14, 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14');

INSERT INTO `rental_applications` (`id`, `property_id`, `renter_id`, `owner_id`, `status`, `message`, `created_at`) VALUES
(1, 1, 2, 1, 'pending', 'Hello, I would like to visit this apartment. We are two adults and one child, and we want to move in next month.', NOW() - INTERVAL 2 DAY),
(2, 2, 2, 1, 'pending', 'Is this home still available from next month?', NOW() - INTERVAL 3 DAY),
(3, 1, 5, 1, 'pending', 'I work at a bank in Gulshan and would live here with my brother. We do not smoke.', NOW() - INTERVAL 1 DAY),
(4, 14, 4, 1, 'approved', 'I start a new job in Gulshan and need a small furnished place for a year.', NOW() - INTERVAL 200 DAY),
(5, 8, 4, 6, 'approved', 'We are a family of four and our school is on the same lane.', NOW() - INTERVAL 290 DAY),
(6, 6, 5, 6, 'approved', 'I take the metro to work, so this location suits me.', NOW() - INTERVAL 250 DAY);

INSERT INTO `viewings` (`property_id`, `renter_id`, `visit_at`, `status`, `created_at`) VALUES
(5, 2, CURDATE() + INTERVAL '3 11' DAY_HOUR, 'confirmed', NOW() - INTERVAL 1 DAY),
(1, 5, CURDATE() + INTERVAL '4 17' DAY_HOUR, 'pending', NOW() - INTERVAL 1 DAY),
(9, 4, CURDATE() + INTERVAL '5 15' DAY_HOUR, 'pending', NOW() - INTERVAL 0 DAY);

INSERT INTO `favorites` (`user_id`, `property_id`) VALUES
(2, 5),
(2, 4),
(2, 11),
(4, 9),
(5, 1),
(5, 6);

INSERT INTO `messages` (`property_id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`) VALUES
(5, 2, 6, 'Hello, is the parking space included in the rent?', 1, NOW() - INTERVAL 30 HOUR),
(5, 6, 2, 'Yes, one space is included. You can see it when you visit.', 0, NOW() - INTERVAL 26 HOUR),
(1, 5, 1, 'Can we visit in the evening? I finish work at five.', 0, NOW() - INTERVAL 20 HOUR);

INSERT INTO `reviews` (`property_id`, `renter_id`, `rating`, `review_text`, `created_at`) VALUES
(14, 4, 5, 'Exactly like the photos. The owner fixed the geyser on the same day I called.', NOW() - INTERVAL 20 DAY),
(8, 4, 4, 'A quiet lane and good neighbours. The water pressure drops a little in the morning.', NOW() - INTERVAL 90 DAY),
(6, 5, 5, 'I timed it: six minutes to the metro. The owner is easy to talk to.', NOW() - INTERVAL 60 DAY);

INSERT INTO `renter_ratings` (`renter_id`, `owner_id`, `property_id`, `rating`) VALUES
(4, 6, 8, 5),
(5, 6, 6, 4);
