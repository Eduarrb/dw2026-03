<?php
    ob_start();
    include "db.php";

    $id = $_GET['id'];
    $query = "DELETE FROM peliculas WHERE peli_id = $id";
    $res = mysqli_query($con, $query);
    if($res) {
        header("Location: ./");
    }
?>

<!-- 
    CRUD 
    C = CREATE
    R = READ
    U = UPDATE
    D = DELETE

-->