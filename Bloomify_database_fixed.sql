-- Bloomify database setup (phpMyAdmin / MySQL)
CREATE DATABASE IF NOT EXISTS bloomify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bloomify;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS contact_messages;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL,
 phone VARCHAR(30),
 role ENUM('customer','admin') DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) UNIQUE,
 description TEXT,
 image VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180),
 description TEXT,
 price DECIMAL(12,2),
 category_id INT,
 flower_type VARCHAR(80),
 image VARCHAR(255),
 stock INT DEFAULT 10,
 availability TINYINT DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_number VARCHAR(40) UNIQUE,
 user_id INT NULL,
 customer_name VARCHAR(120),
 customer_email VARCHAR(160),
 customer_phone VARCHAR(30),
 recipient_name VARCHAR(120),
 recipient_phone VARCHAR(30),
 delivery_address TEXT,
 city VARCHAR(100),
 postal_code VARCHAR(20),
 delivery_date DATE,
 delivery_time VARCHAR(50),
 delivery_method VARCHAR(50),
 payment_method VARCHAR(50),
 delivery_notes TEXT,
 subtotal DECIMAL(12,2),
 delivery_fee DECIMAL(12,2),
 total_price DECIMAL(12,2),
 status VARCHAR(50) DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT,
 product_id INT NULL,
 product_name VARCHAR(180),
 quantity INT,
 price DECIMAL(12,2),
 subtotal DECIMAL(12,2),
 custom_details TEXT,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wishlist (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 product_id INT,
 UNIQUE KEY unique_wish(user_id,product_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120),
 email VARCHAR(160),
 subject VARCHAR(200),
 message TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories(name,description,image) VALUES
('Rose Bouquet','Buket pilihan untuk momen spesial.','rose-bouquet.jpg'),
('Graduation Bouquet','Buket pilihan untuk momen spesial.','graduation-bouquet.jpg'),
('Money Bouquet','Buket pilihan untuk momen spesial.','money-bouquet.jpg'),
('Snack Bouquet','Buket pilihan untuk momen spesial.','snack-bouquet.jpg'),
('Birthday Bouquet','Buket pilihan untuk momen spesial.','birthday-bouquet.jpg'),
('Premium Bouquet','Buket pilihan untuk momen spesial.','premium-bouquet.jpg');

INSERT INTO products(name,description,price,category_id,flower_type,image,stock,availability) VALUES
('Pink Serenity Bouquet','Buket mawar pink dengan wrapping cream yang elegan.',250000,(SELECT id FROM categories WHERE name='Rose Bouquet'),'Rose','pink-serenity.jpg',12,1),
('Red Romance Bouquet','Buket mawar merah untuk momen romantis.',300000,(SELECT id FROM categories WHERE name='Rose Bouquet'),'Rose','red-romance.jpg',10,1),
('White Elegance Bouquet','Buket mawar putih dengan desain minimalis.',275000,(SELECT id FROM categories WHERE name='Rose Bouquet'),'Rose','white-elegance.jpg',8,1),
('Graduation Bloom','Buket bunga untuk merayakan kelulusan.',180000,(SELECT id FROM categories WHERE name='Graduation Bouquet'),'Mixed Flowers','graduation-bloom.jpg',15,1),
('Congrats Sunshine','Buket bunga kuning dengan wrapping ceria.',220000,(SELECT id FROM categories WHERE name='Graduation Bouquet'),'Sunflower','congrats-sunshine.jpg',12,1),
('Pink Graduation Dream','Buket pink pastel untuk hadiah wisuda.',200000,(SELECT id FROM categories WHERE name='Graduation Bouquet'),'Mixed Flowers','pink-graduation.jpg',10,1),
('Golden Wishes','Buket uang dengan dekorasi bunga elegan.',350000,(SELECT id FROM categories WHERE name='Money Bouquet'),'Money','golden-wishes.jpg',7,1),
('Money Bloom Pink','Buket uang dengan wrapping pink premium.',400000,(SELECT id FROM categories WHERE name='Money Bouquet'),'Money','money-bloom-pink.jpg',6,1),
('Luxury Money Bouquet','Buket uang dengan desain mewah.',500000,(SELECT id FROM categories WHERE name='Money Bouquet'),'Money','luxury-money.jpg',5,1),
('Sweet Treat Bouquet','Buket snack dengan wrapping colorful.',175000,(SELECT id FROM categories WHERE name='Snack Bouquet'),'Snack','sweet-treat.jpg',14,1),
('Chocolate Delight','Buket cokelat dan bunga untuk hadiah spesial.',250000,(SELECT id FROM categories WHERE name='Snack Bouquet'),'Chocolate','chocolate-delight.jpg',9,1),
('Birthday Blush','Buket pink untuk hadiah ulang tahun.',230000,(SELECT id FROM categories WHERE name='Birthday Bouquet'),'Rose','birthday-blush.jpg',11,1),
('Sunshine Birthday','Buket bunga kuning dan cream.',250000,(SELECT id FROM categories WHERE name='Birthday Bouquet'),'Sunflower','sunshine-birthday.jpg',8,1),
('Eternal Rose','Buket mawar premium dengan wrapping eksklusif.',450000,(SELECT id FROM categories WHERE name='Premium Bouquet'),'Rose','eternal-rose.jpg',4,1),
('Pastel Dream','Buket bunga pastel dengan perpaduan warna lembut.',325000,(SELECT id FROM categories WHERE name='Premium Bouquet'),'Mixed Flowers','pastel-dream.jpg',7,1),
('Bloomify Signature','Buket signature Bloomify dengan desain premium.',550000,(SELECT id FROM categories WHERE name='Premium Bouquet'),'Mixed Flowers','signature.jpg',3,1);
