-- CineBook general database (cinebook), shared by the Admin, Customer and Manager parts.
-- The same file is kept in Admin/Model and Customer/Model; importing either one is enough.
--
-- How to import: phpMyAdmin > Import > choose this file > Go (no need to select a database first).
-- Safe to import again: tables are only created when missing, and the demo rows are skipped
-- when they already exist, so accounts and bookings you added are kept.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS cinebook CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinebook;

-- Manager login table
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    phone    VARCHAR(20)  NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL          -- hashed with password_hash()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin login table
CREATE TABLE IF NOT EXISTS admins (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    username        VARCHAR(50)  NOT NULL UNIQUE,   -- typed as "Admin ID" on the login page
    password        VARCHAR(255) NOT NULL,          -- hashed with password_hash()
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Customer login table
CREATE TABLE IF NOT EXISTS customers (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,          -- hashed with password_hash()
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Movies, used by all parts
CREATE TABLE IF NOT EXISTS movies (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(150) NOT NULL,
    image    VARCHAR(255) NOT NULL,         -- file name inside the Manager's Images folder
    status   ENUM('now_showing','coming_soon') NOT NULL DEFAULT 'coming_soon',
    genre    VARCHAR(100) NOT NULL DEFAULT '',
    duration VARCHAR(20)  NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Show schedule
CREATE TABLE IF NOT EXISTS shows (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    movie_id    INT NOT NULL,
    show_date   DATE NOT NULL,
    hall        VARCHAR(50) NOT NULL,
    show_time   TIME NOT NULL,
    price       INT NOT NULL,
    total_seats INT NOT NULL DEFAULT 100,
    seats_left  INT NOT NULL,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bookings (customer_id links a booking to a customer account; NULL when there is no account)
CREATE TABLE IF NOT EXISTS bookings (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    customer_name  VARCHAR(100) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    show_id        INT NOT NULL,
    seats          VARCHAR(255) NOT NULL,   -- example: "H-12, H-13"
    seat_count     INT NOT NULL,
    total_amount   INT NOT NULL,
    payment_status ENUM('Paid','Pending','Failed','Refunded') NOT NULL DEFAULT 'Pending',
    booking_status ENUM('Confirmed','Cancelled','Refund Requested') NOT NULL DEFAULT 'Confirmed',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    customer_id    INT NULL,
    FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    INDEX idx_bookings_created (created_at),
    INDEX idx_bookings_show (show_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bring tables made by an older version of this file up to date (keeps their rows).
ALTER TABLE admins
    ADD COLUMN IF NOT EXISTS created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE customers
    ADD COLUMN IF NOT EXISTS created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE movies
    ADD COLUMN IF NOT EXISTS genre VARCHAR(100) NOT NULL DEFAULT '',
    ADD COLUMN IF NOT EXISTS duration VARCHAR(20) NOT NULL DEFAULT '';
ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS customer_id INT NULL;

-- ---------------------------------------------------------------------------
-- Demo data (INSERT IGNORE skips a row whose username or email already exists)
-- ---------------------------------------------------------------------------

-- Manager login: eashfi15@gmail.com / 12345
INSERT IGNORE INTO users (name, phone, email, username, password) VALUES
('Manager', '01712345678', 'eashfi15@gmail.com', 'manager', '$2y$10$XwnpKtNRzbvltOxMMxw4CObv1j7wEfZMMXXySvnkUuseiU/JGT8B.');

-- Admin login: ADM_1001 / Admin@123
INSERT IGNORE INTO admins (name, phone, email, username, password) VALUES
('Demo Admin', '01712345679', 'admin@example.com', 'ADM_1001', '$2y$10$eEuijOQtgYYhzYjqthT69eo6sf8RTcvoIxYV2wIpNmFymRL2pfBUK');

-- Customer login: rahim_uddin / Customer@123
INSERT IGNORE INTO customers (name, phone, email, username, password) VALUES
('Rahim Uddin', '01812345678', 'rahim@example.com', 'rahim_uddin', '$2y$10$ibCPF4Jlk4fz7z5jTlCHdu3WVkauWlAjQDSqS7iugoC0kpJZwpqRa');

INSERT IGNORE INTO movies (id, title, image, status, genre, duration) VALUES
(1,  'Inception',       'inception.jpg',    'now_showing', 'Sci-Fi · Thriller',   '2h 28m'),
(2,  'Interstellar',    'interstellar.jpg', 'now_showing', 'Sci-Fi · Adventure',  '2h 49m'),
(3,  'The Dark Knight', 'darkknight.jpg',   'now_showing', 'Action · Crime',      '2h 32m'),
(4,  'Avatar',          'avatar.jpg',       'coming_soon', 'Sci-Fi · Adventure',  '2h 42m'),
(5,  'Your Name',       'yourname.jpg',     'now_showing', 'Sci-Fi · Adventure',  '2h 49m'),
(6,  'Titanic',         'titanic.jpg',      'now_showing', 'Sci-Fi · Thriller',   '2h 28m'),
(7,  'Wild Robot',      'wildrobot.jpg',    'now_showing', 'Action · Adventure',  '3h 01m'),
(8,  'Murgi chor',      'murgichor.jpg',    'now_showing', 'Action · Crime',      '2h 32m'),
(9,  'FROZEN II',       'frozen2.jpg',      'now_showing', 'Animation · Family',  '1h 43m'),
(10, 'Mulan',           'mulan.jpg',        'now_showing', 'Action · Adventure',  '2h 04m');

INSERT IGNORE INTO shows (id, movie_id, show_date, hall, show_time, price, total_seats, seats_left) VALUES
(1, 1, CURDATE(),                 'Hall 1', '12:00:00', 400, 100, 35),
(2, 2, CURDATE(),                 'Hall 2', '15:00:00', 400, 100, 20),
(3, 3, CURDATE(),                 'Hall 1', '18:00:00', 500, 100, 12),
(4, 4, CURDATE() + INTERVAL 7 DAY, 'Hall 2', '21:00:00', 500, 100, 48);

INSERT IGNORE INTO bookings
    (id, customer_name, customer_email, show_id, seats, seat_count, total_amount, payment_status, booking_status, created_at, customer_id) VALUES
(1, 'Rahim Uddin',    'rahim@example.com',    1, 'H-12, H-13',    2, 800,  'Paid',     'Confirmed',        NOW() - INTERVAL 1 DAY, NULL),
(2, 'Fatema Begum',   'fatema@example.com',   2, 'C-5',           1, 400,  'Paid',     'Confirmed',        NOW(),                  NULL),
(3, 'Tanvir Hasan',   'tanvir@example.com',   3, 'A-1, A-2, A-3', 3, 1500, 'Refunded', 'Cancelled',        NOW() - INTERVAL 3 DAY, NULL),
(4, 'Nusrat Jahan',   'nusrat@example.com',   4, 'D-8, D-9',      2, 1000, 'Pending',  'Confirmed',        NOW() - INTERVAL 2 DAY, NULL),
(5, 'Arif Chowdhury', 'arif@example.com',     1, 'H-1',           1, 400,  'Paid',     'Refund Requested', NOW() - INTERVAL 1 DAY, NULL),
(6, 'Sharmin Akter',  'sharmin@example.com',  2, 'B-3, B-4',      2, 800,  'Paid',     'Confirmed',        NOW() - INTERVAL 4 DAY, NULL),
(7, 'Kamal Hossain',  'kamal@example.com',    3, 'F-7',           1, 500,  'Paid',     'Confirmed',        NOW() - INTERVAL 5 DAY, NULL),
(8, 'Mehedi Hasan',   'mehedi@example.com',   4, 'E-2, E-3, E-4', 3, 1500, 'Paid',     'Cancelled',        NOW() - INTERVAL 6 DAY, NULL);

-- Link bookings to customer accounts that use the same email.
UPDATE bookings b JOIN customers c ON c.email COLLATE utf8mb4_unicode_ci = b.customer_email COLLATE utf8mb4_unicode_ci
SET b.customer_id = c.id
WHERE b.customer_id IS NULL OR b.customer_id <> c.id;
