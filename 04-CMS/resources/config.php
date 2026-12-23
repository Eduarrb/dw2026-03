<?php
    ob_start();

    defined("DS") ? null : define("DS", DIRECTORY_SEPARATOR);

    // ROUTES
    require_once "routes/landingRoutes.php";
    require_once "routes/adminRoutes.php";

    // UTILS
    require_once 'utils/util.php';
    require_once 'caller.php';
    
?>