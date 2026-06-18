<?php
require_once 'libs/router/router.php';
require_once 'app/controllers/cancion.api.controller.php';
require_once 'app/controllers/interprete.api.controller.php';

$router = new Router();


$router->addRoute('canciones', 'GET', 'CancionApiController', 'getAllCanciones');
$router->addRoute('canciones/:id', 'PUT', 'CancionApiController', 'updateCancion');

$router->addRoute('canciones/:id', 'GET', 'CancionApiController', 'getCancionById');
$router->addRoute('canciones', 'POST', 'CancionApiController', 'insertCancion');

$router->addRoute('interpretes', 'GET', 'InterpreteApiController', 'getAllInterpretes');
$router->addRoute('interpretes/:id', 'GET', 'InterpreteApiController', 'getInterpreteById');
$router->addRoute('interpretes', 'POST', 'InterpreteApiController', 'insertInterprete');
$router->addRoute('interpretes/:id', 'PUT', 'InterpreteApiController', 'updateInterprete');

$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);