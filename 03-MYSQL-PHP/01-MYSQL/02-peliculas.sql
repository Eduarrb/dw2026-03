CREATE DATABASE netflix

USE netflix

CREATE TABLE peliculas (
    peli_id INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
    peli_nombre VARCHAR(100) NOT NULL,
    peli_genero VARCHAR(50) NOT NULL,
    peli_estreno DATE NOT NULL,
    peli_duracion INT UNSIGNED NOT NULL,
    peli_restricciones VARCHAR(50) NOT NULL
)

INSERT INTO peliculas (peli_nombre, peli_genero, peli_estreno, peli_duracion,peli_restricciones) VALUES
    ("El Padrino", "Drama", "1972-03-24", 179, "R"),
    ("Titanic", "Romance", "1997-12-19", 194, "PG-13"),
    ("Jurassic Park", "Aventura", "1993-06-11", 127, "PG-13"),
    ("Avengers: Endgame", "Acción", "2019-04-26", 181, "PG-13"),
    ("Inception", "Ciencia Ficción", "2010-07-16", 148, "PG-13"),
    ("The Dark Knight", "Acción", "2008-07-18", 152, "PG-13"),
    ("Forrest Gump", "Drama", "1994-07-06", 142, "PG-13"),
    ("The Matrix", "Ciencia Ficción", "1999-03-31", 136, "R"),
    ("Gladiator", "Acción", "2000-05-05", 154, "R"),
    ("Avatar", "Ciencia Ficción", "2009-12-18", 162, "PG-13"),
    ("The Lion King", "Animación", "1994-06-15", 88, "G")

SELECT * FROM peliculas

SELECT * FROM peliculas WHERE peli_id = 3

SELECT * FROM peliculas WHERE peli_restricciones = "PG-13"

SELECT * FROM peliculas WHERE peli_nombre = "Inception"

INSERT INTO peliculas (peli_nombre, peli_genero, peli_estreno, peli_duracion, peli_restricciones) VALUES
    ("Spiderman: No Way Home", "accion", "2021-12-17", 128, "PG-13")

SELECT * FROM peliculas WHERE peli_genero = "Acción"


