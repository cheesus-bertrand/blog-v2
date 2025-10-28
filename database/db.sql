CREATE DATABASE IF NOT EXISTS `blog_db`;
USE `blog_db`;

CREATE TABLE IF NOT EXISTS `Users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(60) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Posts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`)
        REFERENCES `Users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (`category_id`)
        REFERENCES `Categories` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS `Comments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `post_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `comment_text` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`post_id`)
        REFERENCES `Posts` (`id`)
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    FOREIGN KEY (`user_id`)
        REFERENCES `Users` (`id`)
        ON DELETE CASCADE 
        ON UPDATE CASCADE
);

-- dummy data

INSERT INTO `Users` (`id`, `username`, `email`, `password`) VALUES
(1, 'SommelierLeo', 'leo@vinblog.com', 'password_hash_placeholder'),
(2, 'VineyardVistor', 'visitor@grape.com', 'another_hash');

INSERT INTO `Categories` (`id`, `name`) VALUES
(1, 'Red Wines'),
(2, 'Terroir & Regions'),
(3, 'Food Pairing');

INSERT INTO `Posts` (`id`, `user_id`, `category_id`, `title`, `content`) VALUES
(1, 1, 1, 'The Bold Allure of Bordeaux', 'A deep dive into the five major regions of Bordeaux and the characteristics of their Cabernet Sauvignon blends. Understanding the difference between Left Bank and Right Bank styles.'),
(2, 2, 2, 'Exploring Volcanic Soils in Italy', 'How the rich, dark soil from Mount Etna influences the unique minerality and structure of Sicilian wines. A true taste of place.'),
(3, 1, 3, 'Perfect Match: Tacos and Riesling', 'Forget beer—the acidity and slight sweetness of a dry Riesling cuts perfectly through spicy, fatty taco fillings. An unexpected, yet brilliant, pairing guide.');

INSERT INTO `Comments` (`post_id`, `user_id`, `comment_text`) VALUES
(1, 2, 'Great article! Do you prefer Left Bank or Right Bank blends for cellaring? I lean toward Pauillac.'),
-- User 1 comments on Post 2
(2, 1, 'I agree, Etna Rosso is fascinating. Have you tried the Nerello Mascalese grape from that area? It''s truly unique.'),
-- User 2 comments on Post 3
(3, 2, 'Mind blown! I never thought to pair Riesling with Tacos. I will definitely try this weekend!');
