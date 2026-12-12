<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>
<body>
    <?php include 'db.php'; ?>
    <h1 class="text-center bg-danger text-white pt-5 pb-5">Bienvenidos a Netflix</h1>
    <section class="container">
        <div class="row py-4">
            <a href="add.php" class="btn btn-success mr-2">Agregar Pelicula</a>
            <a href="#" class="btn btn-info">Directores</a>
        </div>
        <div class="row">
            <?php
                $query = "SELECT * FROM peliculas a INNER JOIN directores b ON a.peli_dire_id = b.dire_id";
                // var_dump($query);
                $res = mysqli_query($con, $query);
            ?>
            
            <?php while($fila = mysqli_fetch_assoc($res)) : // { ?>

                <article class="col-md-3 mb-4">
                    <img src="https://m.media-amazon.com/images/S/pv-target-images/de5c375a3a73f93e7a3bdf4c5c0f6a13cd984defd23429a7a56ff0572beb1482.jpg" alt="La odisea" width="100%">
                    <h4>
                        <?php echo $fila['peli_nombre']; ?>
                    </h4>
                    <div>
                        <strong>Director:</strong> <?php echo $fila['dire_nombres'] . " " . $fila['dire_apellidos']; ?>
                    </div>
                    <div>
                        <strong>Género:</strong> <?php echo $fila['peli_genero']; ?>
                    </div>
                    <div>
                        <strong>Rating:</strong> <?php echo $fila['peli_restricciones']; ?>
                    </div>
                    <div>
                        <a href="#" class="btn btn-warning">editar</a>
                        <a href="#" class="btn btn-danger">borrar</a>
                    </div>
                </article>

            <?php endwhile; // } ?>

        </div>
    </section>
</body>
</html>