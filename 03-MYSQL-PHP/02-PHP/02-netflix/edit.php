<?php ob_start(); ?>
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
            <h2 class="col-md-12 text-center mb-4">Editar nueva película</h2>
            
            <?php
                $id = $_GET['id'];
                $query = "SELECT * FROM peliculas WHERE peli_id = $id";
                $res_peli = mysqli_query($con, $query);
                $peli = mysqli_fetch_assoc($res_peli);
            ?>
            <form class="col-md-6" method="post">
                <div class="form-group">
                    <label for="peli_nombre">Nombre de la película</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="peli_nombre" 
                        name="peli_nombre" 
                        value="<?php echo $peli['peli_nombre']; ?>"
                    >
                </div>
                <div class="form-group">
                    <label for="peli_genero">Género de la película</label>
                    <input type="text" class="form-control" id="peli_genero" name="peli_genero" value="<?php echo $peli['peli_genero']; ?>">
                </div>
                <div class="form-group">
                    <label for="peli_estreno">Fecha de estreno</label>
                    <input type="date" class="form-control" id="peli_estreno" name="peli_estreno" value="<?php echo $peli['peli_estreno']; ?>">
                </div>
                <div class="form-group">
                    <label for="peli_duracion">Duración</label>
                    <input type="number" class="form-control" id="peli_duracion" name="peli_duracion" min="20" max="240" value="<?php echo $peli['peli_duracion']; ?>">
                </div>
                <div class="form-group">
                    <label for="peli_restricciones">Restricciones</label>
                    <input type="text" class="form-control" id="peli_restricciones" name="peli_restricciones" value="<?php echo $peli['peli_restricciones']; ?>">
                </div>
                <div class="form-group">
                    <label for="peli_dire_id">Director</label>
                    <?php 
                        $dire_query = "SELECT * FROM directores";
                        $dire_res = mysqli_query($con, $dire_query);
                    ?>
                    <select name="peli_dire_id" id="peli_dire_id" class="form-control">
                        <option value="" selected disabled>- Selecciona un director -</option>
                        <?php while($dire_fila = mysqli_fetch_assoc($dire_res)) : ?>
                            <?php if($dire_fila['dire_id'] === $peli['peli_dire_id']): ?>
                                <option value="<?php echo $dire_fila['dire_id']; ?>" selected>
                                    <?php echo $dire_fila['dire_nombres'] . " " . $dire_fila['dire_apellidos']; ?>
                                </option>
                            <?php else : ?>
                                <option value="<?php echo $dire_fila['dire_id']; ?>">
                                    <?php echo $dire_fila['dire_nombres'] . " " . $dire_fila['dire_apellidos']; ?>
                                </option>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="peli_img">Imagen desde una url</label>
                    <input type="text" class="form-control" id="peli_img" name="peli_img" value="<?php echo $peli['peli_img']; ?>">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
            <pre>
                <?php
                    if($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $peli_nombre = $_POST['peli_nombre'];
                        $peli_genero = $_POST['peli_genero'];
                        $peli_estreno = $_POST['peli_estreno'];
                        $peli_duracion = $_POST['peli_duracion'];
                        $peli_restricciones = $_POST['peli_restricciones'];
                        $peli_dire_id = $_POST['peli_dire_id'];
                        $peli_img = $_POST['peli_img'];

                        $query_update = "UPDATE peliculas SET peli_nombre = '$peli_nombre', peli_genero = '$peli_genero', peli_estreno = '$peli_estreno', peli_duracion = $peli_duracion, peli_restricciones = '$peli_restricciones', peli_dire_id = $peli_dire_id, peli_img = '$peli_img' WHERE peli_id = $id";

                        $res = mysqli_query($con, $query_update);
                        if($res) {
                            header("Location: ./");
                        }
                    }
                ?>
            </pre>
        </div>
    </section>
</body>
</html>