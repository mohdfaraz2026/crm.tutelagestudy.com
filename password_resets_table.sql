-- Create password_resets table for Tutelage CRM
-- Run this SQL query in phpMyAdmin

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `user_type` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `email` (`email`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Optional: Add indexes for better performance
ALTER TABLE `password_resets` ADD INDEX `idx_email_user_type` (`email`, `user_type`);
ALTER TABLE `password_resets` ADD INDEX `idx_created_at` (`created_at`);
ALTER TABLE `password_resets` ADD INDEX `idx_expires_at` (`expires_at`);

-- Sample query to test table
-- INSERT INTO `password_resets` (`email`, `token`, `user_type`, `expires_at`, `used`) 
-- VALUES ('test@example.com', 'test_token_123', 'counsellor', DATE_ADD(NOW(), INTERVAL 1 HOUR), 0);

-- Query to clean expired tokens (run periodically)
-- DELETE FROM `password_resets` WHERE `expires_at` < NOW() OR `used` = 1;
