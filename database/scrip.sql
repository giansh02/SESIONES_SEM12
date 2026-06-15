CREATE DATABASE IF NOT EXISTS sesiones12_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

USE sesiones12_db;

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO usuarios (usuario, password, nombre, rol) VALUES
('admin',   '$2y$12$tOVbihdeoqE47cdUcefbpO4iFWoodlegybP.m97/AZQeEm9xx8/eC', 'Gian Carlos Sh', 'Administrador'),
('mvargas', '$2y$12$fvRGaIVIjKCrMgWdmL1lYu4TtxZhN3qkHfr3IRJYqbL.es593oEm6', 'Maria Vargas Lopez', 'Supervisor'),
('crios',   '$2y$12$j2Jz2xCJi.3ZPSkgygXg7Okek5tp0rY1GCYdUHzw5TpyZmSkZrDOy', 'Carlos Rios Mendoza', 'Operador'),
('lflores', '$2y$12$pv98J5XSjfxczQflKminyuRdLB4AFp/zneoLsVXFbXfUSQ.plC3kK', 'Lucia Flores Quispe', 'Invitado');