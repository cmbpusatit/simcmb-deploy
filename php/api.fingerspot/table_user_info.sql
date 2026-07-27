-- Table untuk menyimpan data user dari mesin (via get_userinfo webhook)
CREATE TABLE IF NOT EXISTS `t_user_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cloud_id` varchar(50) NOT NULL,
  `pin` varchar(50) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `privilege` varchar(10) DEFAULT '1',
  `password` varchar(50) DEFAULT NULL,
  `rfid` varchar(100) DEFAULT NULL,
  `template` text,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user` (`cloud_id`, `pin`),
  KEY `idx_cloud_id` (`cloud_id`),
  KEY `idx_pin` (`pin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
