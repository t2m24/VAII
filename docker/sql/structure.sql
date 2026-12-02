CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(40) NOT NULL UNIQUE,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `albums` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `title` VARCHAR(255) NOT NULL,
    `artist` VARCHAR(255) NOT NULL,
    `release_year` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_album_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `songs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `title` VARCHAR(255) NOT NULL,
    `artist` VARCHAR(255) NOT NULL,
    `genre` VARCHAR(100) NULL,
    `release_year` INT NULL,
    `album_id` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_song_album`
        FOREIGN KEY (`album_id`) REFERENCES `albums`(`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_song_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
    ('admin', 'admin@example.test', '$2y$10$CqBnJQSP.vENiWxgfWqlgOQwvJCiW9LAfQpRf1hjU/fsH9AexLS2.', 'admin'),
    ('user', 'user@example.test', '$2y$10$9RAtXGGmEPjw/GppGZRF7Oe2joLO0zIGAvqIL/4IfUhK4dUbXYXYy', 'user');

INSERT INTO `albums` (`title`, `artist`, `release_year`) VALUES
    ('Midnight Sessions', 'Artist Name', 2024),
    ('After Hours', 'The Weeknd', 2020);

INSERT INTO `songs` (`title`, `artist`, `genre`, `release_year`, `album_id`) VALUES
    ('Song Title', 'Artist Name', 'Indie / Alternative', 2024, 1),
    ('Blinding Lights', 'The Weeknd', 'Pop / Synthwave', 2020, 2);
