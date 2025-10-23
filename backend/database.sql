CREATE DATABASE IF NOT EXISTS crudd_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE crudd_db;
CREATE TABLE IF NOT EXISTS financieras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  tipo ENUM('Banco','Cooperativa','Fintech','Otro') NOT NULL DEFAULT 'Banco',
  telefono VARCHAR(30) NULL,
  direccion VARCHAR(255) NULL,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
INSERT INTO financieras (nombre, tipo, telefono, direccion, estado) VALUES
('Banco Demo', 'Banco', '555-1111', 'Av. Central 123', 'activo'),
('Coop Sol', 'Cooperativa', '555-2222', 'Calle 9 #12-34', 'inactivo');
