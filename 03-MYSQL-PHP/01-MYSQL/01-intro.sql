-- CONEXION POR TERMINAL 
MYSQL -u root -p

-- QUERIES
-- MYSQL NO ES KEY SENSITIVE

SHOW DATABASES

show databases

-- crear una base de datos
CREATE DATABASE prueba

USE prueba

-- 💥💥💥 CON MUCHO CUIDADO - NO BORREN EN PRODUCCION, SOLO EN ENTORNOS DE PRUEBA
DROP DATABASE prueba

CREATE TABLE personas (
    id INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
    nombres VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    dni CHAR(8) NOT NULL UNIQUE,
    fechaNac DATETIME NOT NULL
)

SHOW TABLES

DESC personas

-- 💥💥💥 ELIMINAR UNA TABLA
DROP TABLE personas

-- 💥💥 Hacerlo en un entorno de pruebas o desarrollo
ALTER TABLE personas ADD COLUMN email VARCHAR(50) NOT NULL UNIQUE AFTER apellidos

-- ⚡⚡ INSERTAR DATOS
INSERT INTO personas (nombres, apellidos, email, dni, fechaNac) 
    VALUES ('Juan', 'Perez', 'juan.perez@example.com', '12345678', '1990-01-01')

SELECT * FROM personas

INSERT INTO personas (nombres, apellidos, email, dni, fechaNac)
    VALUES ('Maria', 'Gomez', 'maria.gomez@example.com', '87654321', '1992-05-15'),
        ('Juan', 'Perez', 'juan.perez@example.com', '12345678', '1990-01-01'),
        ('Carlos', 'Lopez', 'carlos.lopez@example.com', '11111111', '1995-12-10'),
        ('Ana', 'Martinez', 'ana.martinez@example.com', '22222222', '1998-03-20'),
        ('Luis', 'Rodriguez', 'luis.rodriguez@example.com', '33333333', '2000-07-15')

-- 💥💥💥 ELIMINAR DATOS NO ES RECOMENDABLE, PONER UN CAMPO COMO ACTIVO, DE BAJA, 0
DELETE FROM personas

DELETE FROM personas WHERE id = 9

-- 💥💥
TRUNCATE TABLE personas

-- *(todos los campos) => comodin
SELECT * FROM personas

SELECT nombres, apellidos FROM personas

SELECT id, nombres, apellidos FROM personas ORDER BY apellidos DESC

SELECT id, CONCAT(nombres, apellidos) FROM personas

SELECT id, CONCAT(nombres, " ", apellidos) FROM personas

-- ALIAS
SELECT id, CONCAT(nombres, " ", apellidos) AS usuario FROM personas

DROP DATABASE prueba