-- Select/create the target database in your hosting panel before importing this file.
CREATE TABLE IF NOT EXISTS projects (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(140) NOT NULL UNIQUE,
 summary VARCHAR(500) NOT NULL,
 stack VARCHAR(300) NOT NULL,
 project_url VARCHAR(500) NULL,
 source_url VARCHAR(500) NULL,
 accent ENUM('green','blue','violet','amber') NOT NULL DEFAULT 'green',
 featured TINYINT(1) NOT NULL DEFAULT 1,
 sort_order SMALLINT NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS contact_messages (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 ip_hash CHAR(64) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_created(created_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS rate_limits (
 ip_hash CHAR(64) NOT NULL PRIMARY KEY,
 attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
 window_started BIGINT UNSIGNED NOT NULL
) ENGINE=InnoDB;
INSERT INTO projects(title,summary,stack,project_url,source_url,accent,sort_order) VALUES
('Online Food Ordering Website','A web-based ordering experience that lets customers browse restaurant menus, customize their selections, and place orders for delivery.','PHP, MySQL, HTML, CSS, JavaScript',NULL,NULL,'green',1),
('Frontend E-Commerce Website','A responsive storefront interface with product pages, a shopping cart, and checkout, designed for clear navigation and browsing across devices.','HTML, CSS, JavaScript',NULL,NULL,'blue',2)
ON DUPLICATE KEY UPDATE summary=VALUES(summary),stack=VALUES(stack),accent=VALUES(accent),sort_order=VALUES(sort_order);
