CREATE TABLE directores (
    dire_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    dire_nombres VARCHAR(50) NOT NULL,
    dire_apellidos VARCHAR(50) NOT NULL
)

INSERT INTO directores (dire_nombres, dire_apellidos) VALUES
    ('Fransis', 'Ford Coppola'),
    ('James', 'Cameron'),
    ('Joe', 'Russo'),
    ('Christopher', 'Nolan'),
    ('Ridley', 'Scott')

ALTER TABLE peliculas ADD COLUMN peli_dire_id INT UNSIGNED AFTER peli_id

UPDATE peliculas SET peli_dire_id = 1 WHERE peli_id = 1
UPDATE peliculas SET peli_dire_id = 2 WHERE peli_id = 2
UPDATE peliculas SET peli_dire_id = 2 WHERE peli_id = 10
UPDATE peliculas SET peli_dire_id = 3 WHERE peli_id = 4
UPDATE peliculas SET peli_dire_id = 4 WHERE peli_id = 5
UPDATE peliculas SET peli_dire_id = 4 WHERE peli_id = 6
UPDATE peliculas SET peli_dire_id = 5 WHERE peli_id = 9

SELECT * FROM peliculas a INNER JOIN directores B ON a.peli_dire_id = b.dire_id

-- ⚡⚡ PROPIEDADES DE PRIMARY KEY & FOREIGN KEY
-- 1. AYUDAN A MANTENER INTEGRIDAD DE DATOS
-- 2. MEJORAN EL RENDIMIENTO DE LAS CONSULTAS
-- 3. MARCAR RELACIONES ENTRE TABLAS -> RESTRICCIONES

-- ⚡⚡ RESTRICCIONES DE RELACIONES
-- 1. restrict: Evita la eliminacion o actualizacion de registros de la tabla principal relaciona o referencial
-- 2. cascade: Permite la eliminacion o actualizacion de registros en la tabla dependiente y automaticamente elimina o actualiza los registro relacionados desde la tabla referencial
-- 3. set null: Establece campos nulos en la eliminacion o actualizacion en la tabla dependiente
-- 4. no action: No realiza ninguna accion

ALTER TABLE peliculas
    ADD CONSTRAINT fk_direId FOREIGN KEY (peli_dire_id)
    REFERENCES directores(dire_id)
    ON DELETE RESTRICT ON UPDATE RESTRICT

DELETE FROM directores WHERE dire_id = 1
DELETE FROM directores WHERE dire_id = 2

DELETE FROM peliculas WHERE peli_id = 2

ALTER TABLE peliculas DROP CONSTRAINT fk_direId
ALTER TABLE peliculas DROP FOREIGN KEY fk_direId

ALTER TABLE peliculas
    ADD CONSTRAINT fk_direId FOREIGN KEY (peli_dire_id)
    REFERENCES directores(dire_id)
    ON DELETE CASCADE ON UPDATE CASCADE

DELETE FROM directores WHERE dire_id = 4
