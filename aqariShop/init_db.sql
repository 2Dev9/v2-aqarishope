-- init_db.sql
CREATE DATABASE IF NOT EXISTS aqari_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE aqari_shop;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('seller','buyer','ads_admin') NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name  VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(50) NULL,
  city  VARCHAR(100) NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  type ENUM('sale','rent','land','commercial') NOT NULL,
  price DECIMAL(15,2) NOT NULL DEFAULT 0,
  city VARCHAR(100) NULL,
  bedrooms  INT NOT NULL DEFAULT 0,
  bathrooms INT NOT NULL DEFAULT 0,
  area      INT NOT NULL DEFAULT 0,
  image_path VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ملاحظة: قم بإنشاء حساب بائع من صفحة register.html (اختر role = seller)
-- ثم سجّل الدخول بهذا الحساب لإضافة العقارات.


CREATE TABLE IF NOT EXISTS ads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  link_url VARCHAR(255) NULL,
  media_type ENUM('image','video') NOT NULL DEFAULT 'image',
  image_path VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ads_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
