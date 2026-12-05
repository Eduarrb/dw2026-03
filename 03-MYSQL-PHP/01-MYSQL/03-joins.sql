SELECT * FROM peliculas a, personajes b WHERE a.peli_id = b.per_peli_id

SELECT * FROM peliculas a INNER JOIN personajes b ON a.peli_id = b.per_peli_id

INSERT INTO actores (act_nombres, act_apellidos) VALUES
    ("Tom", "Hanks"),
    ("Emma", "Watson"),
    ("Denzel", "Washington"),
    ("Natalie", "Portman"),
    ("Brad", "Pitt"),
    ("Angelina", "Jolie"),
    ("Johnny", "Depp"),
    ("Scarlett", "Johansson"),
    ("Will", "Smith"),
    ("Charlize", "Theron")

SELECT * FROM actores a INNER JOIN personajes b ON a.act_id = b.per_act_id

SELECT * FROM actores a LEFT JOIN personajes b ON a.act_id = b.per_act_id

SELECT * FROM actores a RIGHT JOIN personajes b ON a.act_id = b.per_act_id

-- 3 tablas a mas

SELECT 
    a.peli_id,
    a.peli_nombre,
    b.per_peli_id,
    b.per_nombre,
    b.per_act_id
FROM peliculas a 
    LEFT JOIN personajes b ON a.peli_id = b.per_peli_id
    ORDER BY b.per_act_id

SELECT 
    a.peli_id,
    a.peli_nombre,
    b.per_peli_id,
    b.per_nombre,
    b.per_act_id,
    c.act_id,
    c.act_nombres
FROM peliculas a 
    LEFT JOIN personajes b ON a.peli_id = b.per_peli_id
    RIGHT JOIN actores c ON c.act_id = b.per_act_id

