-- CineBook database V2 (section_l)
-- Import this file from phpMyAdmin > Import (no need to select a database first)
-- WARNING: this file drops and recreates all tables. If the database already exists and you want to keep its data, run Database\migrate_v2.sql instead.

CREATE DATABASE IF NOT EXISTS section_l CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE section_l;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS shows;
DROP TABLE IF EXISTS movies;
DROP TABLE IF EXISTS users;

-- Login user table
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    phone    VARCHAR(20)  NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL          -- hashed with password_hash()
);

-- Movies shown on Manager Home (V2: status column - now_showing / coming_soon)
CREATE TABLE movies (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    title  VARCHAR(150) NOT NULL,
    image  VARCHAR(255) NOT NULL,           -- file name inside the Images folder
    status ENUM('now_showing','coming_soon') NOT NULL DEFAULT 'coming_soon'
);

-- Show schedule for Manager Home (V2: show_date column)
CREATE TABLE shows (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    movie_id    INT NOT NULL,
    show_date   DATE NOT NULL,
    hall        VARCHAR(50) NOT NULL,
    show_time   TIME NOT NULL,
    price       INT NOT NULL,
    total_seats INT NOT NULL DEFAULT 100,
    seats_left  INT NOT NULL,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

-- Booking Management (V2)
CREATE TABLE bookings (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    customer_name  VARCHAR(100) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    show_id        INT NOT NULL,
    seats          VARCHAR(255) NOT NULL,   -- jemon: "H-12, H-13"
    seat_count     INT NOT NULL,
    total_amount   INT NOT NULL,
    payment_status ENUM('Paid','Pending','Failed','Refunded') NOT NULL DEFAULT 'Pending',
    booking_status ENUM('Confirmed','Cancelled','Refund Requested') NOT NULL DEFAULT 'Confirmed',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE,
    INDEX idx_bookings_created (created_at),
    INDEX idx_bookings_show (show_id)
);

-- Login: eashfi15@gmail.com / 12345
INSERT INTO users (name, phone, email, username, password) VALUES
('Manager', '01712345678', 'eashfi15@gmail.com', 'manager', '$2y$10$XwnpKtNRzbvltOxMMxw4CObv1j7wEfZMMXXySvnkUuseiU/JGT8B.');

INSERT INTO movies (title, image, status) VALUES
('Inception',       'inception.jpg',   'now_showing'),
('Interstellar',    'interstellar.jpg','now_showing'),
('The Dark Knight', 'darkknight.jpg',  'now_showing'),
('Avatar',          'avatar.jpg',      'coming_soon');

INSERT INTO shows (movie_id, show_date, hall, show_time, price, total_seats, seats_left) VALUES
(1, CURDATE(),                'Hall 1', '12:00:00', 400, 100, 35),
(2, CURDATE(),                'Hall 2', '15:00:00', 400, 100, 20),
(3, CURDATE(),                'Hall 1', '18:00:00', 500, 100, 12),
(4, CURDATE() + INTERVAL 7 DAY, 'Hall 2', '21:00:00', 500, 100, 48);

INSERT IGNORE INTO bookings
    (id, customer_name, customer_email, show_id, seats, seat_count, total_amount, payment_status, booking_status, created_at) VALUES
(1, 'Rahim Uddin',    'rahim@example.com',    1, 'H-12, H-13',       2, 800,  'Paid',     'Confirmed',        NOW() - INTERVAL 1 DAY),
(2, 'Fatema Begum',   'fatema@example.com',   2, 'C-5',              1, 400,  'Paid',     'Confirmed',        NOW()),
(3, 'Tanvir Hasan',   'tanvir@example.com',   3, 'A-1, A-2, A-3',    3, 1500, 'Refunded', 'Cancelled',        NOW() - INTERVAL 3 DAY),
(4, 'Nusrat Jahan',   'nusrat@example.com',   4, 'D-8, D-9',         2, 1000, 'Pending',  'Confirmed',        NOW() - INTERVAL 2 DAY),
(5, 'Arif Chowdhury', 'arif@example.com',     1, 'H-1',              1, 400,  'Paid',     'Refund Requested', NOW() - INTERVAL 1 DAY),
(6, 'Sharmin Akter',  'sharmin@example.com',  2, 'B-3, B-4',         2, 800,  'Paid',     'Confirmed',        NOW() - INTERVAL 4 DAY),
(7, 'Kamal Hossain',  'kamal@example.com',    3, 'F-7',              1, 500,  'Paid',     'Confirmed',        NOW() - INTERVAL 5 DAY),
(8, 'Mehedi Hasan',   'mehedi@example.com',   4, 'E-2, E-3, E-4',    3, 1500, 'Paid',     'Cancelled',        NOW() - INTERVAL 6 DAY);
