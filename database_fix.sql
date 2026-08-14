-- Pearlora Jewellery - Database Migration
-- Run this SQL to fix missing columns in existing database

USE `pearlora`;

-- Add missing low_stock_alert column to products table if it doesn't exist
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `low_stock_alert` int(11) DEFAULT 5 AFTER `stock_status`;

-- Add missing weight column if it doesn't exist
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `weight` decimal(10,2) DEFAULT NULL AFTER `low_stock_alert`;

-- Add missing cost_price column if it doesn't exist
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `cost_price` decimal(10,2) DEFAULT NULL AFTER `compare_price`;

-- Add missing views column if it doesn't exist
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `views` int(11) DEFAULT 0 AFTER `meta_description`;

-- Add missing updated_at column if it doesn't exist
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add missing updated_at column to categories if it doesn't exist
ALTER TABLE `categories` 
ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add missing updated_at column to customers if it doesn't exist
ALTER TABLE `customers` 
ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add missing updated_at column to cart if it doesn't exist
ALTER TABLE `cart` 
ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Create product_images table if it doesn't exist
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
