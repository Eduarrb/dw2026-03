<?php
    function post_validarRegistro() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombres = trim($_POST['nombres']);
            dd($nombres);
        }
    }
?>