-- Создание базы данных (если она еще не создана)
CREATE DATABASE IF NOT EXISTS `practice_site` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `practice_site`;

-- Удаляем старые таблицы трамвайного маршрута, чтобы избежать конфликтов структур
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `favorite_routes`;
DROP TABLE IF EXISTS `purchased_tickets`;
DROP TABLE IF EXISTS `tram_routes`;


-- 1. ТАБЛИЦА ПОЛЬЗОВАТЕЛЕЙ (users)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. ТАБЛИЦА МАРШРУТОВ ЭЛЕКТРИЧЕК (train_routes)
CREATE TABLE IF NOT EXISTS `train_routes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `train_number` VARCHAR(15) NOT NULL UNIQUE,
    `route_name` VARCHAR(255) NOT NULL,
    `train_type` VARCHAR(50) NOT NULL DEFAULT 'Стандарт',
    `schedule` TEXT NOT NULL,
    `price` INT DEFAULT 120
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. ТАБЛИЦА ИЗБРАННЫХ НАПРАВЛЕНИЙ (favorite_routes)
CREATE TABLE IF NOT EXISTS `favorite_routes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `route_id` INT NOT NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`route_id`) REFERENCES `train_routes`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `user_route` (`user_id`, `route_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. ТАБЛИЦА КОРЗИНЫ БИЛЕТОВ (cart)
CREATE TABLE IF NOT EXISTS `cart` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `route_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`route_id`) REFERENCES `train_routes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 5. ТАБЛИЦА КУПЛЕННЫХ БИЛЕТОВ (purchased_tickets)
CREATE TABLE IF NOT EXISTS `purchased_tickets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `route_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `purchase_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`route_id`) REFERENCES `train_routes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- НАПОЛНЕНИЕ МАРШРУТАМИ ЭЛЕКТРИЧЕК
-- ============================================================

INSERT IGNORE INTO `train_routes` (`id`, `train_number`, `route_name`, `train_type`, `schedule`, `price`) VALUES
(1, '№ 6102', 'Центральный вокзал — Зеленый Бор', 'Стандарт', 'Ежедневно: 06:15, 08:40, 14:20, 18:05. Время в пути: 1 ч 10 мин.', 135),
(2, '№ 7014 «Ласточка»', 'Центральный вокзал — Приморск (Скоростной)', 'Комфорт / Экспресс', 'Пятница и выходные: 09:00, 12:30, 17:15, 21:00. Время в пути: 45 мин.', 280),
(3, '№ 6345', 'Западный Посёлок — Солнечная Долина', 'Стандарт', 'По будням: 07:00, 07:45, 17:30, 19:15. Время в пути: 1 ч 35 мин.', 160);
