-- Create database
CREATE DATABASE IF NOT EXISTS museum_finder;
USE museum_finder;

-- Create museums table
CREATE TABLE IF NOT EXISTS museums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('Art', 'History', 'Science', 'Children', 'Other') NOT NULL DEFAULT 'Other',
    location VARCHAR(255) NOT NULL,
    address TEXT,
    contact VARCHAR(100),
    website VARCHAR(255),
    description TEXT
);
