
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `auto-ylli`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `auto-ylli`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(32) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cars` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `brand` VARCHAR(80) NOT NULL,
  `model` VARCHAR(120) NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `mileage` INT UNSIGNED NOT NULL DEFAULT 0,
  `transmission` VARCHAR(50) NOT NULL,
  `fuel` VARCHAR(50) NOT NULL,
  `color` VARCHAR(20) NOT NULL DEFAULT 'Silver',
  `image_url` TEXT NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('available','sold') NOT NULL DEFAULT 'available',
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cars_status_idx` (`status`),
  KEY `cars_brand_idx` (`brand`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `car_id` INT UNSIGNED NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('pending','completed') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `inquiries_user_idx` (`user_id`),
  KEY `inquiries_car_idx` (`car_id`),
  CONSTRAINT `inquiries_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiries_car_fk` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cars` (`brand`,`model`,`year`,`price`,`mileage`,`transmission`,`fuel`,`image_url`,`description`,`featured`)
SELECT * FROM (
  SELECT 'Mercedes-Benz','C-Class 220d',2021,28900,68000,'Automatik','Diesel','https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',1 UNION ALL
  SELECT 'Mercedes-Benz','E-Class 220d',2022,42900,45000,'Automatik','Diesel','https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Mercedes-Benz','GLC 300',2021,39900,57000,'Automatik','Benzinë','https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'BMW','320d M Sport',2022,34500,52000,'Automatik','Diesel','https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'BMW','X5 xDrive30d',2020,52900,76000,'Automatik','Diesel','https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'BMW','520d Luxury',2021,38900,61000,'Automatik','Diesel','https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Audi','A6 40 TDI',2021,36900,59000,'Automatik','Diesel','https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Audi','Q5 40 TDI quattro',2022,44900,42000,'Automatik','Diesel','https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Audi','A4 35 TDI',2020,27900,72000,'Automatik','Diesel','https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Volkswagen','Golf 8 2.0 TDI',2022,23900,49000,'Automatik','Diesel','https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Škoda','Octavia 2.0 TDI',2022,24900,47000,'Automatik','Diesel','https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0 UNION ALL
  SELECT 'Volkswagen','Tiguan 2.0 TDI',2021,31900,63000,'Automatik','Diesel','https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=1000&q=82','Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',0
) AS `seed_cars`
WHERE NOT EXISTS (SELECT 1 FROM `cars` LIMIT 1);
