-- ==============================================
-- CREAR BASE DE DATOS
-- ==============================================
CREATE DATABASE IF NOT EXISTS dms_empresarial;
USE dms_empresarial;

-- ==============================================
-- TABLA: AREAS
-- ==============================================
CREATE TABLE areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    permisos_base JSON NOT NULL DEFAULT (
        JSON_OBJECT(
            'ver', TRUE,
            'descargar', FALSE,
            'imprimir', FALSE
        )
    ),
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==============================================
-- TABLA: USUARIOS
-- ==============================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    ci VARCHAR(20) NOT NULL UNIQUE,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    area_id INT,
    rol ENUM('admin','gerente','usuario') DEFAULT 'usuario',
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (area_id) REFERENCES areas(id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- ==============================================
-- TABLA: CARPETAS
-- ==============================================
CREATE TABLE carpetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    padre_id INT NULL,
    ruta VARCHAR(255) NOT NULL,
    creada_por INT NOT NULL,
    creada_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (padre_id) REFERENCES carpetas(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (creada_por) REFERENCES usuarios(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================================
-- TABLA: DOCUMENTOS
-- ==============================================
CREATE TABLE documentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    carpeta_id INT NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(255) NOT NULL,
    tipo VARCHAR(10) DEFAULT 'pdf',
    subido_por INT NOT NULL,
    fecha_subida DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (subido_por) REFERENCES usuarios(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================================
-- TABLA: PERMISOS POR ÁREA (BASE)
-- ==============================================
CREATE TABLE permisos_area (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_id INT NOT NULL,
    documento_id INT NOT NULL,
    puede_ver BOOLEAN DEFAULT TRUE,
    puede_descargar BOOLEAN DEFAULT FALSE,
    puede_imprimir BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (area_id) REFERENCES areas(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (documento_id) REFERENCES documentos(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY (area_id, documento_id)
);

-- ==============================================
-- TABLA: PERMISOS INDIVIDUALES (EXCEPCIONES)
-- ==============================================
CREATE TABLE permisos_usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    documento_id INT NOT NULL,
    puede_ver BOOLEAN DEFAULT TRUE,
    puede_descargar BOOLEAN DEFAULT FALSE,
    puede_imprimir BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (documento_id) REFERENCES documentos(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY (usuario_id, documento_id)
);

-- =========================================
