-- Create courier settings table
CREATE TABLE IF NOT EXISTS `courier_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `courier_name` varchar(50) NOT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `api_secret` varchar(255) DEFAULT NULL,
  `api_endpoint` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courier_name` (`courier_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default courier options
INSERT INTO `courier_settings` (`courier_name`, `is_active`) VALUES
('pathao', 0),
('redx', 0),
('steadfast', 0),
('paperfly', 0),
('ecourier', 0);
