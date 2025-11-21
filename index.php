<?php
include "generic/Autoload.php";
require __DIR__ . '/vendor/autoload.php';

use generic\Controller;

if (isset($_GET['param'])) {
    $controller = new Controller();
    $controller->verificarChamadas($_GET['param']);
}