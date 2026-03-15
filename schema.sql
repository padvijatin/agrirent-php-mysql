-- AgriRent Database Schema
-- Run in phpMyAdmin after creating 'agrirent' DB

CREATE TABLE IF NOT EXISTS `equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Note: Populate with data from admin panel or INSERTs matching e_img files
-- Example:
-- INSERT INTO `equipment` (`name`, `description`, `image`, `price_per_day`) VALUES ('Roller', 'Heavy duty soil roller for compaction', '1762706495_Roller.jpg', 1500.00);

