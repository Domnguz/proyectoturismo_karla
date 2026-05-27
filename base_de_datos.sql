-- ============================================
-- BASE DE DATOS — TURISMO PERÚ
-- Ejecutar en phpMyAdmin de XAMPP
-- ============================================

CREATE DATABASE IF NOT EXISTS turismo_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE turismo_db;

-- ---- Tabla de destinos ----
CREATE TABLE IF NOT EXISTS destinos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)    NOT NULL,
    descripcion TEXT            NOT NULL,
    ubicacion   VARCHAR(100)    NOT NULL,
    precio      DECIMAL(10,2)   NOT NULL,
    duracion    VARCHAR(50)     NOT NULL,
    categoria   VARCHAR(50)     NOT NULL,
    imagen      VARCHAR(255)    NOT NULL,
    destacado   TINYINT(1)      DEFAULT 0,
    creado_en   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
);

-- ---- Tabla de mensajes de contacto ----
CREATE TABLE IF NOT EXISTS contactos (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(100)  NOT NULL,
    email     VARCHAR(150)  NOT NULL,
    telefono  VARCHAR(20),
    mensaje   TEXT          NOT NULL,
    estado    TINYINT(1)    NOT NULL DEFAULT 1,
    fecha     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- ---- Datos de ejemplo ----
INSERT INTO destinos (nombre, descripcion, ubicacion, precio, duracion, categoria, imagen, destacado) VALUES
(
    'Machu Picchu',
    'La ciudadela inca más famosa del mundo, ubicada en lo alto de los Andes. Una experiencia única llena de historia, misterio y paisajes incomparables que te dejarán sin aliento.',
    'Cusco, Perú', 299.00, '3 días / 2 noches', 'Arqueológico',
    'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=800&q=80', 1
),
(
    'Lago Titicaca',
    'El lago navegable más alto del mundo a 3,800 msnm. Visita las islas flotantes de los Uros y sumérgete en la cultura ancestral aymara con sus tradiciones vivas.',
    'Puno, Perú', 189.00, '2 días / 1 noche', 'Cultural',
    'https://images.unsplash.com/photo-1580834341580-8c17a3a630ca?w=800&q=80', 1
),
(
    'Líneas de Nazca',
    'Misteriosos geoglifos trazados en el desierto hace más de 2,000 años. Sobrevuela en avioneta y admira figuras gigantescas que solo se pueden apreciar desde el aire.',
    'Ica, Perú', 149.00, '1 día', 'Misterio',
    'https://images.unsplash.com/photo-1609137144813-7d9921338f24?w=800&q=80', 1
),
(
    'Río Amazonas',
    'Adéntrate en la selva más grande del mundo. Avistamiento de fauna exótica, paseos en canoa, comunidades nativas y una biodiversidad que no encontrarás en ningún otro lugar.',
    'Loreto, Perú', 349.00, '4 días / 3 noches', 'Aventura',
    'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=800&q=80', 0
),
(
    'Cañón del Colca',
    'Uno de los cañones más profundos del mundo. Observa el majestuoso vuelo del cóndor andino, disfruta de baños termales y comunidades que mantienen vivas sus tradiciones.',
    'Arequipa, Perú', 219.00, '2 días / 1 noche', 'Naturaleza',
    'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80', 0
),
(
    'Huacachina',
    'El oasis del desierto peruano rodeado de imponentes dunas de arena. Vive la adrenalina del sandboard y los recorridos en buggy por paisajes de otro planeta.',
    'Ica, Perú', 99.00, '1 día', 'Aventura',
    'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=800&q=80', 0
);
