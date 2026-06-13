<?php
require_once 'libs/router/router.php';
require_once 'app/controllers/cancion.api.controller.php';

$router = new Router();


$router->addRoute('canciones', 'GET', 'CancionApiController', 'getAllCanciones');
$router->addRoute('canciones/:id', 'PUT', 'CancionApiController', 'updateCancion');


$router->addRoute('canciones/:id', 'GET', 'CancionApiController', 'getCancionById');
$router->addRoute('canciones', 'POST', 'CancionApiController', 'insertCancion');

$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);