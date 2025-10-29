CREATE DATABASE IF NOT EXISTS student_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE student_portal;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  roll_no VARCHAR(50) NOT NULL UNIQUE,
  section VARCHAR(10) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL,
  college VARCHAR(150) NOT NULL,
  password_hash CHAR(64) NOT NULL, -- SHA-256 hex
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;


INSERT INTO users (name, roll_no, section, semester, college, password_hash) VALUES
('Akash Kumar',  'BCA-40520-23', 'C', 5, 'BIT Mesra, Ranchi', SHA2('Skynet', 256)),
('Pranav Kumar',  'BCA-40529-23', 'C', 5, 'BIT Mesra, Ranchi', SHA2('Pranav529', 256)),
('Rishabh Raj',  'BCA-40526-23', 'C', 5, 'BIT Mesra, Ranchi', SHA2('Rishabh526', 256)),
('Rishabh Raj',  'BCA-40511-23', 'C', 5, 'BIT Mesra, Ranchi', SHA2('Anubhav511', 256)),
('Piyush Kumar',  'BCA-40517-23', 'C', 5, 'BIT Mesra, Ranchi', SHA2('Piyush517', 256));

