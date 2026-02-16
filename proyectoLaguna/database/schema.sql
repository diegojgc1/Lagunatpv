  --
-- Base de datos: prote25db
--
-- 1. CREAR USUARIO DEDICADO
CREATE USER IF NOT EXISTS 'prote25bd'@'localhost' 
IDENTIFIED BY 'Pr0t325DB!Seqr';

-- 2. CREAR Y SELECCIONAR BASE DE DATOS
DROP DATABASE IF EXISTS prote25db;
CREATE DATABASE prote25db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE prote25db;

-- 3. OTORGAR PERMISOS
GRANT ALL PRIVILEGES ON prote25db.* TO 'prote25bd'@'localhost';
FLUSH PRIVILEGES;


drop table if exists tbperfil;
drop table if exists tbusuarioprote;

-- Tabla de usuarios de la aplicación
CREATE TABLE IF NOT EXISTS tbusuarioprote (
    nombcusuapp VARCHAR(30) PRIMARY KEY,
    passusuapp VARCHAR(255) NOT NULL,
    idprote INT,
    idperfil INT
);

-- ALTER TABLE tbusuarioprote 
--  MODIFY COLUMN passusuapp VARCHAR(255) NOT NULL COLLATE utf8mb4_bin;

-- Tabla de perfiles de la aplicación
CREATE TABLE IF NOT EXISTS tbperfil (
    idperfil INT PRIMARY KEY AUTO_INCREMENT,
    descperfil VARCHAR(50)
);
