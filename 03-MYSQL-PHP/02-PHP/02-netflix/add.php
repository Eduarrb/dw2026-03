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
        <div class="row justify-content-center">
            <h2 class="col-md-12 text-center mb-4">Agregar nueva película</h2>
            <form class="col-md-6">
                <div class="form-group">
                    <label for="peli_nombre">Nombre de la película</label>
                    <input type="text" class="form-control" id="peli_nombre" name="peli_nombre">
                </div>
                <div class="form-group">
                    <label for="peli_genero">Género de la película</label>
                    <input type="text" class="form-control" id="peli_genero" name="peli_genero">
                </div>
            </form>
        </div>
    </section>
</body>
</html>