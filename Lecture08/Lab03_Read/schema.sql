CREATE DATABASE IF NOT EXISTS webdev2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webdev2;
CREATE TABLE IF NOT EXISTS students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 department VARCHAR(100) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_students_department (department)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS employees (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 position VARCHAR(100) NOT NULL,
 salary DECIMAL(12,2) UNSIGNED NOT NULL,
 department VARCHAR(100) NOT NULL DEFAULT 'IT',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_employees_department (department)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS articles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(200) NOT NULL,
 body TEXT NOT NULL,
 FULLTEXT INDEX ft_title_body (title,body)
) ENGINE=InnoDB;
INSERT INTO articles (title,body) SELECT 'PHP and MySQL workshop','Learn PHP programming, prepared statements and database design.' WHERE NOT EXISTS (SELECT 1 FROM articles);
INSERT INTO articles (title,body) SELECT 'Student registration opens','Register for semester courses and review student records.' WHERE NOT EXISTS (SELECT 1 FROM articles WHERE title='Student registration opens');
INSERT INTO articles (title,body) SELECT 'JavaScript laboratory','Practice browser forms and JavaScript events.' WHERE NOT EXISTS (SELECT 1 FROM articles WHERE title='JavaScript laboratory');
CREATE TABLE IF NOT EXISTS announcements (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(200) NOT NULL,
 body TEXT NOT NULL,
 FULLTEXT INDEX ft_title_body (title,body)
) ENGINE=InnoDB;
INSERT INTO announcements (title,body) SELECT 'PHP and MySQL workshop','Learn PHP programming, prepared statements and database design.' WHERE NOT EXISTS (SELECT 1 FROM announcements);
INSERT INTO announcements (title,body) SELECT 'Student registration opens','Register for semester courses and review student records.' WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE title='Student registration opens');
INSERT INTO announcements (title,body) SELECT 'JavaScript laboratory','Practice browser forms and JavaScript events.' WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE title='JavaScript laboratory');
