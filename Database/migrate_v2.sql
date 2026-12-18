-- CineBook V2 migration (for an existing section_l database)
-- Select section_l in phpMyAdmin and run this in the SQL tab, OR:
--   C:\xampp\mysql\bin\mysql.exe -u root < migrate_v2.sql
-- NOTE: run this only once (if the columns already exist you will see an error, which is normal).

USE section_l;

-- 1) Add the status column to movies (now_showing / coming_soon)
ALTER TABLE movies
ADD COLUMN status ENUM('now_showing','coming_soon') NOT NULL DEFAULT 'coming_soon';

UPDATE movies SET status = 'now_showing' WHERE id IN (1, 2, 3);
-- Avatar (id 4) stays coming_soon (the default)

-- 2) Add the show_date column to shows
ALTER TABLE shows ADD COLUMN show_date DATE DEFAULT NULL;
UPDATE shows SET show_date = CURDATE();
ALTER TABLE shows MODIFY COLUMN show_date DATE NOT NULL;

-- 3) Bookings table (for Booking Management)
CREATE TABLE IF NOT EXISTS bookings (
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

-- 4) Demo bookings (for testing list/filter/actions)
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
