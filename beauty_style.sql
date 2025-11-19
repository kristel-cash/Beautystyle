-- Base de Datos para Beauty Style
CREATE DATABASE IF NOT EXISTS tokito-salon;
USE tokito-salon;

-- Tabla de administradores
CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de servicios
CREATE TABLE servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255),
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de estilistas
CREATE TABLE estilistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100),
    foto VARCHAR(255),
    activo BOOLEAN DEFAULT TRUE,
    orden INT DEFAULT 0
);

-- Tabla de reservaciones
CREATE TABLE reservaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(100) NOT NULL,
    celular VARCHAR(20) NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    servicio_id INT,
    estilista_id INT,
    estado ENUM('pendiente', 'aceptada', 'rechazada', 'completada') DEFAULT 'pendiente',
    notas TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id),
    FOREIGN KEY (estilista_id) REFERENCES estilistas(id)
);

-- Tabla de configuración del sitio
CREATE TABLE configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(50) UNIQUE NOT NULL,
    valor TEXT,
    tipo VARCHAR(20) DEFAULT 'texto'
);

-- Insertar administrador por defecto (contraseña: liane-mv25)
INSERT INTO administradores (email, password, nombre) 
VALUES ('elianevasquez58@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador');

-- Insertar servicios de ejemplo
INSERT INTO servicios (nombre, descripcion, precio, imagen) VALUES
('corte de pelo', 'Cuidado completo de manos con esmaltado perfecto', 50.00, '1.jpg'),
('Pedicura', 'Tratamiento relajante para pies hermosos y cuidados', 60.00, '6.jpg'),
('Maquillaje', 'Maquillaje profesional para cualquier ocasión', 120.00, '5.jpg'),
('Alisado', 'Alisado permanente con productos de alta calidad', 300.00, '.jpg'),
('Peinados', 'Peinados elegantes para eventos especiales', 80.00, '8.jpg'),
('Lifting de Cejas', 'Realza tu mirada con un lifting profesional', 70.00, '2.jpg'),
('Limpieza Facial', 'Tratamiento facial profundo y revitalizante', 100.00, '3'),
('manicura', 'Corte personalizado según tu estilo', 40.00, '4.jpg');

-- Insertar estilistas de ejemplo
INSERT INTO estilistas (nombre_completo, especialidad, foto, orden) VALUES
('María González', 'Especialista en Coloración y Peinados', 'estilista1.jpg', 1),
('Ana Rodríguez', 'Experta en Manicura y Pedicura', 'estilista2.jpg', 2),
('Laura Martínez', 'Maquilladora Profesional', 'estilista3.jpg', 3),
('Carmen López', 'Especialista en Tratamientos Faciales', 'estilista4.jpg', 4);

-- Insertar configuraciones del sitio
INSERT INTO configuracion (clave, valor, tipo) VALUES
('logo', 'logo.png', 'imagen'),
('telefono', '77372040', 'texto'),
('whatsapp', '59177372040', 'texto'),
('facebook', 'https://facebook.com/beautystyle', 'texto'),
('instagram', 'https://instagram.com/beautystyle', 'texto'),
('direccion', 'Av.centeno/atras del mercado 12 de marzo', 'texto'),
('horario', 'Lunes a Sábado: 9:00 AM - 7:00 PM', 'texto');