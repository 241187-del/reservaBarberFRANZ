SET NAMES utf8mb4;
DROP DATABASE IF EXISTS barberfranz;
CREATE DATABASE barberfranz CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE barberfranz;

-- Usuario: generaliza Cliente y Administrador
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(80) NOT NULL,
  apellidos VARCHAR(80) NOT NULL,
  telefono VARCHAR(20),
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE servicios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(255),
  duracion_min INT NOT NULL DEFAULT 30,
  precio DECIMAL(8,2) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1
);

-- Bloques de atención (RF-12). dia_semana: 1 = lunes ... 7 = domingo
CREATE TABLE horarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dia_semana TINYINT NOT NULL,
  hora TIME NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_dia_hora (dia_semana, hora)
);

CREATE TABLE citas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  servicio_id INT NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  estado ENUM('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'pendiente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- Vale 1 si la cita ocupa el horario; NULL si está cancelada
  ocupa TINYINT AS (IF(estado = 'cancelada', NULL, 1)) PERSISTENT,
  -- RN-05: un horario ocupado no puede asignarse otra vez
  UNIQUE KEY uq_horario_ocupado (fecha, hora, ocupa),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id)
);

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),
  precio DECIMAL(8,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  imagen VARCHAR(255),
  activo TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE galeria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100),
  tipo ENUM('foto','video') NOT NULL DEFAULT 'foto',
  archivo VARCHAR(255) NOT NULL,
  subido_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);