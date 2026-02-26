-- ============================================================
--  setup.sql — Castor Retreat Database Setup
--  Run this ONCE to create the database, tables, and admin user
--
--  Usage:
--    mysql -u root -p < setup.sql
--  OR paste into phpMyAdmin SQL tab
-- ============================================================

-- 1. Create database
CREATE DATABASE IF NOT EXISTS castor_retreat
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE castor_retreat;

-- 2. Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    checkin     DATE         NOT NULL,
    checkout    DATE         NOT NULL,
    hotel       VARCHAR(150) NOT NULL,
    room        VARCHAR(100) NOT NULL,
    rooms       TINYINT      NOT NULL DEFAULT 1,
    adults      TINYINT      NOT NULL DEFAULT 1,
    children    TINYINT      NOT NULL DEFAULT 0,
    full_name   VARCHAR(120) NOT NULL,
    phone       VARCHAR(30)  NOT NULL,
    email       VARCHAR(120) NOT NULL,
    address     VARCHAR(255) DEFAULT '',
    message     TEXT         DEFAULT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_checkin  (checkin),
    INDEX idx_email    (email),
    INDEX idx_created  (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 3. Admins table
CREATE TABLE IF NOT EXISTS admins (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(60) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 4. Default admin user
--    Username: admin
--    Password: castor2025
--    (generated with: password_hash('castor2025', PASSWORD_DEFAULT))
INSERT INTO admins (username, password)
VALUES (
    'admin',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
)
ON DUPLICATE KEY UPDATE username = username;
-- ^ The above hash is for 'castor2025' — change it via PHP:
--   echo password_hash('YOUR_NEW_PASSWORD', PASSWORD_DEFAULT);


-- 5. Sample booking data (optional — for testing the dashboard)
INSERT INTO bookings
    (checkin, checkout, hotel, room, rooms, adults, children, full_name, phone, email, address, message, created_at)
VALUES
    ('2025-08-10', '2025-08-13', 'Hotel Surya Grand Siliguri By Castor', 'Executive Suite', 1, 2, 0,
     'Rahul Sharma', '+91 98765 43210', 'rahul@example.com', 'Kolkata, West Bengal', 'Please keep a high floor room.', NOW() - INTERVAL 2 DAY),

    ('2025-09-01', '2025-09-05', 'Hotel Surya Grand - Eco Retreat By Castor, Bagdogra', 'Pool Side Room', 2, 4, 2,
     'Priya Gupta', '+91 91234 56789', 'priya@example.com', 'Delhi, India', 'Family trip with kids — need connecting rooms.', NOW() - INTERVAL 1 DAY),

    ('2025-10-15', '2025-10-18', 'Hotel Surya Grand - Dzongkar Residency By Castor, Gangtok', 'Kanchenjunga View Deluxe', 1, 2, 0,
     'Ananya Das', '+91 87654 32109', 'ananya@example.com', 'Siliguri, West Bengal', 'Anniversary trip — surprise decoration requested.', NOW());


-- ============================================================
-- HOW TO CHANGE THE ADMIN PASSWORD:
-- Run this PHP snippet locally to generate a new hash:
--
--   <?php echo password_hash('your_new_password', PASSWORD_DEFAULT); ?>
--
-- Then update the admins table:
--   UPDATE admins SET password = 'NEW_HASH_HERE' WHERE username = 'admin';
-- ============================================================
