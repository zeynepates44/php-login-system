-- 1. Veritabanını oluştur ve kullan
CREATE DATABASE IF NOT EXISTS myfirstdatabase;
USE myfirstdatabase;

-- 2. Tabloları oluştur
-- Kullanıcı tablosu (tbl_user / users)
CREATE TABLE IF NOT EXISTS tbl_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(64) NOT NULL, -- SHA256 şifreleri tutmak için 64 karakter
    is_first_login BOOLEAN DEFAULT TRUE, -- İlk giriş kontrolü için
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ziyaretçi tablosu (visitor) - siteye giren yetkisiz/yetkili ziyaretçi logları için
CREATE TABLE IF NOT EXISTS visitor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hatalı giriş tablosu (fraud) - şüpheli denemeleri loglamak için
CREATE TABLE IF NOT EXISTS fraud (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempted_username VARCHAR(50),
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45)
);

-- 3. Test için örnek bir kullanıcı ekleyelim.
-- Şifre: '123456'
-- '123456' değerinin SHA256 karşılığı: 8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92
INSERT INTO tbl_user (username, password_hash, is_first_login) 
VALUES ('admin', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', TRUE)
ON DUPLICATE KEY UPDATE username=username;
