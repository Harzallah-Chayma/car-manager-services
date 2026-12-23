-- Car Manager Services - SQL init

CREATE DATABASE IF NOT EXISTS `car_manager` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `car_manager`;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(40) NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  make VARCHAR(80) NOT NULL,
  model VARCHAR(80) NOT NULL DEFAULT '',
  plate VARCHAR(40) NOT NULL UNIQUE,
  owner_user_id INT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX(owner_user_id),
  CONSTRAINT fk_vehicle_user FOREIGN KEY(owner_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  vehicle_id INT NULL,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NULL,
  service_type VARCHAR(120) NOT NULL,
  reservation_date DATE NOT NULL,
  status ENUM('pending','confirmed','cancelled','done') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id), INDEX(vehicle_id), INDEX(status), INDEX(reservation_date),
  CONSTRAINT fk_res_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_res_vehicle FOREIGN KEY(vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed an admin user (password: admin123) - change later!
INSERT INTO users (name,email,password_hash,is_admin,phone) VALUES
('Admin','admin@example.com', '$2y$12$Ft6Sw1TBJ81VMiLDKgpCmukXsd7bWR4SsNiWWb3O4itjiXPdavLpC', 1, NULL)
ON DUPLICATE KEY UPDATE email=email;
