CREATE DATABASE IF NOT EXISTS `vlad_bd` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vlad_bd`;

CREATE TABLE IF NOT EXISTS `users` (
    `user_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `registration_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `spb_map_points` (
    `point_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(120) NOT NULL,
    `street` VARCHAR(160) NOT NULL,
    `address_line` VARCHAR(255) NOT NULL,
    `latitude` DECIMAL(10,7) NOT NULL,
    `longitude` DECIMAL(10,7) NOT NULL,
    `description` TEXT NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`point_id`),
    UNIQUE KEY `uq_spb_map_points_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `spb_map_points` (`title`, `street`, `address_line`, `latitude`, `longitude`, `description`, `sort_order`) VALUES
    ('Невский проспект', 'Невский проспект', 'Центральный участок рядом с Казанским собором', 59.9342800, 30.3241550, 'Главная улица города, где удобно начать прогулку по историческому центру и быстро увидеть ритм Санкт-Петербурга.', 10),
    ('Дворцовая площадь', 'Дворцовая площадь', 'Дворцовая площадь, 2', 59.9398320, 30.3145600, 'Парадное сердце города, вокруг которого собираются Зимний дворец, арка Главного штаба и открытая площадь.', 20),
    ('Исаакиевский собор', 'Исаакиевская площадь', 'Исаакиевская площадь, 4', 59.9340690, 30.3061200, 'Один из главных ориентиров центра с широкими видами на улицы, набережные и купола Петербурга.', 30),
    ('Казанский собор', 'Невский проспект', 'Невский проспект, 25', 59.9343110, 30.3249030, 'Известная городская точка на Невском проспекте, рядом с которой хорошо чувствуется масштаб и движение центра.', 40),
    ('Петропавловская крепость', 'Заячий остров', 'Петропавловская крепость, 3', 59.9502080, 30.3165100, 'Историческая точка основания города и удобное место, чтобы увидеть Неву, бастионы и панораму центра.', 50),
    ('Стрелка Васильевского острова', 'Биржевая площадь', 'Биржевая площадь, 4', 59.9445030, 30.3003460, 'Открытая видовая площадка, откуда хорошо читаются набережные, мосты и главные ансамбли Петербурга.', 60),
    ('Новая Голландия', 'Набережная Адмиралтейского канала', 'Набережная Адмиралтейского канала, 2', 59.9274740, 30.2895610, 'Современное городское пространство в исторической среде, где удобно показать другой ритм центрального Петербурга.', 70),
    ('Летний сад', 'Летний сад', 'Летний сад, литера А', 59.9457720, 30.3358150, 'Зелёная точка в центре города, рядом с набережной Фонтанки и Невой, где можно показать более спокойную сторону Петербурга.', 80)
ON DUPLICATE KEY UPDATE
    `street` = VALUES(`street`),
    `address_line` = VALUES(`address_line`),
    `latitude` = VALUES(`latitude`),
    `longitude` = VALUES(`longitude`),
    `description` = VALUES(`description`),
    `sort_order` = VALUES(`sort_order`);
