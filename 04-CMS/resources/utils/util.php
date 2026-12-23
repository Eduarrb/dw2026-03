<?php
    function getURL() {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    function dd($valor) {
        echo "<pre style='font-size: 1.6rem;'>";
        var_dump($valor);
        echo "</pre>";
        // die();
    }

    function redirect(String $url) {
        header("Location: $url");
    }

?>