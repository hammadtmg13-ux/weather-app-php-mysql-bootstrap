-- SkyCast - Beautiful Weather App
-- Database: skycast_db
-- Run: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS skycast_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skycast_db;

CREATE TABLE IF NOT EXISTS saved_cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_city (city)
);

INSERT INTO saved_cities (city, country) VALUES
('Peshawar', 'Pakistan'),
('Lahore', 'Pakistan'),
('London', 'United Kingdom'),
('Tokyo', 'Japan'),
('Dubai', 'UAE'),
('New York', 'USA')
ON DUPLICATE KEY UPDATE country = VALUES(country);
