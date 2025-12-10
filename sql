-- Create the database
CREATE DATABASE donation_db;

-- Use the database
USE donation_db;

-- Create the donations table
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL, -- Amount in decimal format for precision
    category VARCHAR(100) NOT NULL, -- Category of donation
    name VARCHAR(255) NOT NULL, -- Donor's name
    email VARCHAR(255) NOT NULL, -- Donor's email
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Timestamp of the donation
);
