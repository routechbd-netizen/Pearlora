-- Add 'returned' status to order_status enum
ALTER TABLE `orders` MODIFY COLUMN `order_status` enum('pending','confirmed','processing','shipped','delivered','cancelled','returned') DEFAULT 'pending';

-- Add courier info and tracking link columns
ALTER TABLE `orders` ADD COLUMN `courier_name` varchar(100) DEFAULT NULL AFTER `order_notes`;
ALTER TABLE `orders` ADD COLUMN `tracking_number` varchar(100) DEFAULT NULL AFTER `courier_name`;
ALTER TABLE `orders` ADD COLUMN `tracking_link` varchar(255) DEFAULT NULL AFTER `tracking_number`;
