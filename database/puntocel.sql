CREATE DATABASE IF NOT EXISTS puntocel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE puntocel;

-- 1. Roles
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE
);

-- 2. Usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- 3. Categorías
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

-- 4. Productos (Catálogo)
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    precio_compra DECIMAL(10,2) NOT NULL,
    precio_venta DECIMAL(10,2) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);

-- 5. Inventario (Control de existencias)
CREATE TABLE inventario (
    id_inventario INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL UNIQUE,
    stock_actual INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 2,
    ultima_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- 6. Reparaciones (Equipos de clientes con identificación física o IMEI opcional)
CREATE TABLE reparaciones (
    id_reparacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_cliente VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    equipo_modelo VARCHAR(100) NOT NULL,
    identificador_fisico VARCHAR(150) NOT NULL,
    falla_reportada VARCHAR(200) NOT NULL,
    costo_total DECIMAL(10,2) NOT NULL,
    anticipo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fecha_ingreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('En proceso', 'Listo', 'Entregado') NOT NULL DEFAULT 'En proceso',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- 7. Ventas
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_venta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_venta DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- 8. Detalle de Ventas
CREATE TABLE detalle_ventas (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- 9. Apartados (Pedidos con anticipo mínimo del 50%)
CREATE TABLE apartados (
    id_apartado INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_cliente VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    producto_solicitado VARCHAR(150) NOT NULL,
    precio_total DECIMAL(10,2) NOT NULL,
    anticipo DECIMAL(10,2) NOT NULL,
    saldo_pendiente DECIMAL(10,2) NOT NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_pedido_jueves DATE NOT NULL,
    estado ENUM('Apartado', 'Liquidado', 'Cancelado') NOT NULL DEFAULT 'Apartado',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- ==========================================
-- DATOS INICIALES (Contraseña: 12345)
-- ==========================================
INSERT INTO roles (nombre_rol) VALUES ('Administrador'), ('Vendedor');

INSERT INTO usuarios (id_rol, nombre, usuario, password) VALUES
(1, 'Alexia Admin', 'admin', '$2y$10$bg5Dp7X5l95dYHIN6r6Aj.IdSnft8ftVXvQKhEuDP8QlUVer0Ii2K'),
(2, 'Vendedor Caja', 'vendedor', '$2y$10$bg5Dp7X5l95dYHIN6r6Aj.IdSnft8ftVXvQKhEuDP8QlUVer0Ii2K');

INSERT INTO categorias (nombre) VALUES ('Celular'), ('Funda'), ('Mica'), ('Cargador'), ('Bocina');

-- 22 Productos
INSERT INTO productos (id_categoria, codigo, marca, modelo, precio_compra, precio_venta) VALUES
(1, 'CEL-SAM-A55', 'Samsung', 'Galaxy A55 128GB', 5200.00, 6800.00),
(1, 'CEL-MOT-G54', 'Motorola', 'Moto G54 5G 256GB', 3100.00, 4200.00),
(1, 'CEL-XIA-RN13', 'Xiaomi', 'Redmi Note 13 Pro', 3800.00, 4950.00),
(1, 'CEL-IPH-13', 'Apple', 'iPhone 13 128GB', 9500.00, 11800.00),
(1, 'CEL-SAM-A15', 'Samsung', 'Galaxy A15 128GB', 2300.00, 3150.00),
(2, 'FUN-IPH-15', 'Genérica', 'Funda Silicón iPhone 15', 45.00, 150.00),
(2, 'FUN-IPH-13', 'Uso Rudo', 'Funda Antigolpes iPhone 13', 60.00, 180.00),
(2, 'FUN-SAM-A55', 'Transparente', 'Funda TPU Samsung A55', 35.00, 120.00),
(2, 'FUN-MOT-G54', 'Silicón', 'Funda Suave Moto G54', 40.00, 130.00),
(2, 'FUN-XIA-RN13', 'Magnética', 'Funda Magsafe Redmi Note 13', 65.00, 190.00),
(3, 'MIC-MOT-G54', '9H', 'Mica Cristal Templado Moto G54', 15.00, 80.00),
(3, 'MIC-IPH-15', 'Privacidad', 'Mica Espía iPhone 15', 30.00, 140.00),
(3, 'MIC-SAM-A55', 'Cerámica', 'Mica Cerámica Mate Samsung A55', 25.00, 110.00),
(3, 'MIC-UNI-67', 'Hidrogel', 'Mica Hidrogel Universal', 35.00, 150.00),
(4, 'CAR-SAM-25W', 'Samsung', 'Cubo Carga Rápida 25W USB-C', 180.00, 350.00),
(4, 'CAR-IPH-20W', 'Apple', 'Adaptador Corriente 20W USB-C', 220.00, 450.00),
(4, 'CAR-MOT-33W', 'Motorola', 'TurboPower 33W con Cable', 190.00, 380.00),
(4, 'CAB-USB-C2M', 'Ugreen', 'Cable Reforzado USB-C 2 Metros', 75.00, 180.00),
(5, 'BOC-JBL-GO4', 'JBL', 'Go 4 Bluetooth Portátil', 620.00, 950.00),
(5, 'BOC-JBL-FL6', 'JBL', 'Flip 6 Resistente al Agua', 1650.00, 2350.00),
(5, 'BOC-XIA-MINI', 'Xiaomi', 'Mi Portable Bluetooth Speaker', 280.00, 490.00),
(5, 'BOC-ACT-8P', 'Acteck', 'Bocina 8 Pulgadas con Micrófono', 550.00, 890.00);

INSERT INTO inventario (id_producto, stock_actual, stock_minimo) VALUES
(1, 2, 2), (2, 3, 2), (3, 2, 2), (4, 1, 2), (5, 3, 2),
(6, 2, 2), (7, 8, 2), (8, 12, 2), (9, 6, 2), (10, 1, 2),
(11, 15, 2), (12, 9, 2), (13, 10, 2), (14, 20, 2), (15, 5, 2),
(16, 2, 2), (17, 7, 2), (18, 14, 2), (19, 4, 2), (20, 1, 2),
(21, 5, 2), (22, 3, 2);

INSERT INTO reparaciones (id_usuario, nombre_cliente, telefono, equipo_modelo, identificador_fisico, falla_reportada, costo_total, anticipo, estado) VALUES
(2, 'Carlos Mendoza', '7711234567', 'Samsung Galaxy A54', 'Color violeta, sin chip, mica rota', 'Cambio de display', 1450.00, 750.00, 'En proceso'),
(2, 'Fernanda Ruiz', '7719876543', 'iPhone 11', 'Funda transparente amarilla / IMEI 354892104567891', 'No carga (centro de carga)', 450.00, 250.00, 'Listo');