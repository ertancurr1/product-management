-- Product Management System Database Schema
-- Run this file to set up the database

-- Create database
CREATE DATABASE IF NOT EXISTS product_management;
USE product_management;

-- Drop existing table if exists (for fresh start)
DROP TABLE IF EXISTS products;

-- Create products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    type ENUM('DVD', 'Book', 'Furniture') NOT NULL,
    
    -- DVD attribute
    size INT DEFAULT NULL COMMENT 'Size in MB for DVD',
    
    -- Book attribute
    weight DECIMAL(10, 2) DEFAULT NULL COMMENT 'Weight in KG for Book',
    
    -- Furniture attributes
    height INT DEFAULT NULL COMMENT 'Height in cm for Furniture',
    width INT DEFAULT NULL COMMENT 'Width in cm for Furniture',
    length INT DEFAULT NULL COMMENT 'Length in cm for Furniture',
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Indexes for performance
    INDEX idx_type (type),
    INDEX idx_sku (sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data (optional)
INSERT INTO products (sku, name, price, type, size) VALUES 
('DVD001', 'The Matrix', 19.99, 'DVD', 4700),
('DVD002', 'Inception', 24.99, 'DVD', 8500);

INSERT INTO products (sku, name, price, type, weight) VALUES 
('BOOK001', 'Clean Code', 39.99, 'Book', 0.7),
('BOOK002', 'Design Patterns', 49.99, 'Book', 1.2);

INSERT INTO products (sku, name, price, type, height, width, length) VALUES 
('FURN001', 'Office Chair', 199.99, 'Furniture', 120, 60, 60),
('FURN002', 'Standing Desk', 349.99, 'Furniture', 75, 160, 80);