CREATE DATABASE IF NOT EXISTS `netflix`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `netflix`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `surname` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `movies` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `genre` VARCHAR(100) NOT NULL,
    `release_year` INT NOT NULL,
    `description` TEXT,
    `poster_url` VARCHAR(255) NOT NULL,
    `video_url` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO `users` (`name`, `surname`, `username`, `email`, `password`) VALUES
('Admin', 'User', 'admin', 'admin@netflix.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `movies` (`id`, `title`, `genre`, `release_year`, `description`, `poster_url`, `video_url`) VALUES
(1, 'Big Buck Bunny', 'Animacion', 2008, 'Një lepur i madh dhe i butë përballet me tre brejtës ngacmues në pyll.', 'images/big_buck_bunny.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4'),
(2, 'Sintel', 'Fantashkencë', 2010, 'Një vajzë e re niset në një udhëtim të rrezikshëm në kërkim të dragoit të saj të humbur.', 'images/sintel.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4'),
(3, 'Tears of Steel', 'Sci-Fi', 2012, 'Një grup luftëtarësh dhe shkencëtarësh përpiqen të shpëtojnë botën nga robotët.', 'images/tears_of_steel.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4'),
(4, 'Elephants Dream', 'Mister', 2006, 'Dy personazhe eksplorojnë një botë misterioze dhe mekanike.', 'images/elephants_dream.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4');
