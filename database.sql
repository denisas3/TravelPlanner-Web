CREATE DATABASE IF NOT EXISTS travelplanner_iss CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelplanner_iss;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS properties;
DROP TABLE IF EXISTS remember_tokens;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','proprietar','admin') NOT NULL DEFAULT 'user',
  profile_file VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  property_name VARCHAR(100) NOT NULL,
  judet VARCHAR(50) NOT NULL,
  localitate VARCHAR(50) NOT NULL,
  type VARCHAR(30) NOT NULL,
  rooms INT NOT NULL,
  price_per_night DECIMAL(10,2) NOT NULL DEFAULT 150.00,
  image VARCHAR(255) NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  property_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  persons INT NOT NULL DEFAULT 1,
  status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  property_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE remember_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  selector VARCHAR(32) NOT NULL UNIQUE,
  token_hash VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users(username,email,password_hash,role) VALUES
('andra','andra@test.com', '$2y$10$1gLbQ2cTBhruuFK0SjeYaeW7TqiXJ5ZDp16UfeLdViK.fYbMjxh6O', 'admin'),
('user1','user1@test.com', '$2y$10$1gLbQ2cTBhruuFK0SjeYaeW7TqiXJ5ZDp16UfeLdViK.fYbMjxh6O', 'user'),
('owner1','owner1@test.com', '$2y$10$1gLbQ2cTBhruuFK0SjeYaeW7TqiXJ5ZDp16UfeLdViK.fYbMjxh6O', 'proprietar');
-- parola pentru toate conturile este: parola123

INSERT INTO properties(user_id, property_name, judet, localitate, type, rooms, price_per_night, image, status, description) VALUES
(3, 'Vila cu piscina', 'Constanta', 'Mamaia', 'villa', 5, 450.00, 'images/vila_cu_piscina.jpg', 'approved', 'Vila aproape de plaja, potrivita pentru familie.'),
(3, 'Apartament central', 'Cluj', 'Cluj-Napoca', 'apartment', 2, 220.00, 'images/apartament.jpg', 'approved', 'Apartament modern in zona centrala.'),
(3, 'Camera matrimoniala', 'Brasov', 'Brasov', 'hotel', 1, 180.00, 'images/matrimonial.jpg', 'approved', 'Camera confortabila pentru city break.'),
(3, 'Pensiune munte', 'Brasov', 'Predeal', 'guesthouse', 8, 160.00, 'images/lux.jpg', 'approved', 'Pensiune noua la munte.');
