-- ============================================================
-- FREESTYLE STORE - Tienda de Deportes de Riesgo
-- SQL simplificado: 4 elementos, 2 subcategorías cada uno
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `freestyle_store`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `freestyle_store`;

-- ------------------------------------------------------------
-- Tabla: categorias
-- ------------------------------------------------------------
CREATE TABLE `categorias` (
  `codigo`            INT(11)     NOT NULL AUTO_INCREMENT,
  `nombre`            VARCHAR(50) NOT NULL,
  `activo`            TINYINT(1)  NOT NULL DEFAULT 1,
  `codCategoriaPadre` INT(11)     DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  CONSTRAINT `fk_cat_padre` FOREIGN KEY (`codCategoriaPadre`)
    REFERENCES `categorias` (`codigo`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: usuarios
-- ------------------------------------------------------------
CREATE TABLE `usuarios` (
  `dni`        VARCHAR(9)   NOT NULL,
  `clave`      VARCHAR(255) NOT NULL,
  `nombre`     VARCHAR(30)  NOT NULL,
  `apellidos`  VARCHAR(75)  DEFAULT NULL,
  `direccion`  VARCHAR(50)  DEFAULT NULL,
  `localidad`  VARCHAR(30)  DEFAULT NULL,
  `provincia`  VARCHAR(30)  DEFAULT NULL,
  `telefono`   VARCHAR(9)   DEFAULT NULL,
  `email`      VARCHAR(30)  NOT NULL,
  `rol`        VARCHAR(20)  NOT NULL DEFAULT 'cliente',
  `activo`     TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`dni`),
  UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: articulos
-- ------------------------------------------------------------
CREATE TABLE `articulos` (
  `codigo`      VARCHAR(8)   NOT NULL,
  `nombre`      VARCHAR(50)  NOT NULL,
  `descripcion` VARCHAR(200) DEFAULT NULL,
  `categoria`   INT(11)      NOT NULL,
  `precio`      FLOAT        NOT NULL DEFAULT 0,
  `descuento`   FLOAT        NOT NULL DEFAULT 0,
  `imagen`      VARCHAR(200) DEFAULT NULL,
  `activo`      TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`codigo`),
  CONSTRAINT `fk_art_cat` FOREIGN KEY (`categoria`)
    REFERENCES `categorias` (`codigo`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: pedidos
-- estado: 0=pendiente 1=enviado 2=entregado 3=cancelado
-- ------------------------------------------------------------
CREATE TABLE `pedidos` (
  `idPedido`   INT(11)     NOT NULL AUTO_INCREMENT,
  `fecha`      DATE        NOT NULL,
  `total`      FLOAT       NOT NULL DEFAULT 0,
  `estado`     SMALLINT(6) NOT NULL DEFAULT 0,
  `codUsuario` VARCHAR(9)  NOT NULL,
  `activo`     TINYINT(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (`idPedido`),
  CONSTRAINT `fk_ped_usr` FOREIGN KEY (`codUsuario`)
    REFERENCES `usuarios` (`dni`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: lineapedido
-- ------------------------------------------------------------
CREATE TABLE `lineapedido` (
  `numPedido`   INT(11)    NOT NULL,
  `numLinea`    INT(11)    NOT NULL,
  `codArticulo` VARCHAR(8) NOT NULL,
  `cantidad`    INT(11)    NOT NULL DEFAULT 1,
  `precio`      FLOAT      NOT NULL,
  `descuento`   FLOAT      NOT NULL DEFAULT 0,
  PRIMARY KEY (`numPedido`, `numLinea`),
  CONSTRAINT `fk_lin_ped` FOREIGN KEY (`numPedido`)
    REFERENCES `pedidos` (`idPedido`)
    ON UPDATE CASCADE,
  CONSTRAINT `fk_lin_art` FOREIGN KEY (`codArticulo`)
    REFERENCES `articulos` (`codigo`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- CATEGORIAS
-- ============================================================

-- Elementos raiz
INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(1, 'Tierra', 1, NULL),
(2, 'Agua',   1, NULL),
(3, 'Aire',   1, NULL),
(4, 'Fuego',  1, NULL);

-- Tierra
INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(5, 'Escalada',    1, 1),
(6, 'Skate & BMX', 1, 1);

-- Agua
INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(7, 'Surf',            1, 2),
(8, 'Kayak & Rafting', 1, 2);

-- Aire
INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(9,  'Paracaidismo', 1, 3),
(10, 'Ala Delta',    1, 3);

-- Fuego
INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(11, 'Motocross',       1, 4),
(12, 'Parkour Extremo', 1, 4);

-- ============================================================
-- USUARIOS (contrasena de todos: password)
-- ============================================================
INSERT INTO `usuarios` VALUES
('12345678A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Admin', 'FreeStyle', 'Calle Adrenalina 1', 'Elche', 'Alicante', '966000001',
 'admin@freestylestore.es', 'admin', 1),
('87654321B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Carlos', 'Ramos Vega', 'Avda Riesgo 5', 'Alicante', 'Alicante', '966000002',
 'empleado@freestylestore.es', 'empleado', 1),
('11111111C', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Sara', 'Lopez Ruiz', 'Calle Extreme 3', 'Murcia', 'Murcia', '966000003',
 'cliente@freestylestore.es', 'cliente', 1);

-- ============================================================
-- ARTICULOS
-- Solo necesitas 4 fotos:
--   uploads/img/tierra.jpg
--   uploads/img/agua.jpg
--   uploads/img/aire.jpg
--   uploads/img/fuego.jpg
-- Descargalas de unsplash.com y ponlas en esa carpeta
-- ============================================================

-- TIERRA - Escalada
INSERT INTO `articulos` VALUES
('ESC001', 'Cuerda Dinamica 60m',   'Cuerda dinamica 9.8mm para escalada deportiva y via ferrata', 5,  89.99, 10, 'uploads/img/tierra.jpg', 1),
('ESC002', 'Arnes de Escalada Pro', 'Arnes regulable con acolchado maximo para largas jornadas',   5,  74.95,  0, 'uploads/img/tierra.jpg', 1),
('ESC003', 'Casco Climbing Shield', 'Casco ultraligero certificado CE EN12492',                    5,  65.00,  5, 'uploads/img/tierra.jpg', 1);

-- TIERRA - Skate & BMX
INSERT INTO `articulos` VALUES
('SKT001', 'Tabla Skate Maple 8"',  'Tabla arce canadiense 7 capas concavidad media street',       6,  59.99,  0, 'uploads/img/tierra.jpg', 1),
('SKT002', 'Casco Skate Halfpipe',  'Casco certificado ASTM con forro EPS doble densidad',          6,  44.95, 10, 'uploads/img/tierra.jpg', 1),
('BMX001', 'BMX Freestyle 20"',     'Bicicleta BMX cromoly 4130 con pegs de acero incluidos',       6, 349.00,  5, 'uploads/img/tierra.jpg', 1);

-- AGUA - Surf
INSERT INTO `articulos` VALUES
('SRF001', 'Tabla Surf Shortboard', 'Shortboard de epoxy para olas de tamano medio-alto 3 quillas', 7, 399.00,  0, 'uploads/img/agua.jpg', 1),
('SRF002', 'Neopreno 4/3mm Full',   'Neopreno completo de invierno con cierre exterior en espalda', 7, 229.95, 10, 'uploads/img/agua.jpg', 1),
('SRF003', 'Leash Surf 8 pies',     'Leash de poliuretano 7mm para olas de hasta overhead',         7,  24.99,  0, 'uploads/img/agua.jpg', 1);

-- AGUA - Kayak & Rafting
INSERT INTO `articulos` VALUES
('KYK001', 'Kayak Aguas Bravas',    'Kayak de polietileno para aguas bravas con proteccion de proa', 8, 899.00,  0, 'uploads/img/agua.jpg', 1),
('KYK002', 'Remo Kayak Carbono',    'Remo de carbono 197cm bipartido con paletas asimetricas',       8, 149.99, 10, 'uploads/img/agua.jpg', 1),
('KYK003', 'Casco Rafting ABS',     'Casco de polietileno con mentonera para rafting extremo',       8,  54.95,  0, 'uploads/img/agua.jpg', 1);

-- AIRE - Paracaidismo
INSERT INTO `articulos` VALUES
('PAR001', 'Altimetro Digital AAD', 'Altimetro de muneca con alarmas audibles a 1000m y 600m',      9, 189.00,  0, 'uploads/img/aire.jpg', 1),
('PAR002', 'Gafas Skydive Pro',     'Gafas de caida libre con lentes intercambiables anti-UV',       9,  69.95,  5, 'uploads/img/aire.jpg', 1),
('PAR003', 'Mono Skydive Ultralight','Mono de paracaidismo de cordura ultraligero con bolsillos',    9, 129.99, 10, 'uploads/img/aire.jpg', 1);

-- AIRE - Ala Delta
INSERT INTO `articulos` VALUES
('ALD001', 'Casco Ala Delta Integral','Casco integral certificado vuelo libre visera panoramica',   10, 249.00,  0, 'uploads/img/aire.jpg', 1),
('ALD002', 'Variometro GPS BT',     'Variometro con GPS integrado pantalla color y app movil',      10, 349.95,  5, 'uploads/img/aire.jpg', 1),
('ALD003', 'Guantes Vuelo Libre',   'Guantes de vuelo libre con palma reforzada dedos tactiles',    10,  39.99,  0, 'uploads/img/aire.jpg', 1);

-- FUEGO - Motocross
INSERT INTO `articulos` VALUES
('MXC001', 'Casco Motocross MX Pro','Casco motocross homologado ECE 22.06 ventilacion total',       11, 289.00,  5, 'uploads/img/fuego.jpg', 1),
('MXC002', 'Botas MX Enduro',       'Botas enduro con proteccion tobillo y cierre BOA',             11, 199.95,  0, 'uploads/img/fuego.jpg', 1),
('MXC003', 'Kit Jersey + Pantalon', 'Kit completo jersey y pantalon motocross poliester tecnico',   11,  89.95, 15, 'uploads/img/fuego.jpg', 1);

-- FUEGO - Parkour Extremo
INSERT INTO `articulos` VALUES
('PKR001', 'Zapatillas Parkour Grip','Zapatillas con suela vibram y refuerzo lateral para parkour', 12, 109.00,  0, 'uploads/img/fuego.jpg', 1),
('PKR002', 'Guantes Parkour Pro',   'Guantes sin dedos con palma de silicona antideslizante',       12,  29.99,  0, 'uploads/img/fuego.jpg', 1),
('PKR003', 'Pantalon Cargo Flex',   'Pantalon cargo con tejido elastico 4 direcciones',             12,  69.95, 10, 'uploads/img/fuego.jpg', 1);

-- ============================================================
-- PEDIDOS DE EJEMPLO
-- ============================================================
INSERT INTO `pedidos` (`idPedido`, `fecha`, `total`, `estado`, `codUsuario`, `activo`) VALUES
(1, CURDATE(), 423.99, 2, '11111111C', 1),
(2, CURDATE(), 189.00, 0, '11111111C', 1);

INSERT INTO `lineapedido` VALUES
(1, 1, 'SRF001', 1, 399.00, 0),
(1, 2, 'SRF003', 1,  24.99, 0),
(2, 1, 'PAR001', 1, 189.00, 0);

COMMIT;
