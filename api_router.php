<?php
require_once 'libs/router/router.php';
require_once 'libs/jwt/jwt.php';
require_once 'libs/jwt/jwt.middleware.php';
require_once 'app/controllers/cancion.api.controller.php';
require_once 'app/controllers/auth.api.controller.php';


$router = new Router();
// Se ejecuta en cada request; si hay token válido completa $request->user, si no lo deja en null
$router->addMiddleware(new JWTMiddleware());
$router->addRoute('login', 'POST', 'AuthApiController', 'login');

$router->addRoute('canciones', 'GET', 'CancionApiController', 'getAllCanciones');
$router->addRoute('canciones/:id', 'PUT', 'CancionApiController', 'updateCancion');

$router->addRoute('canciones/:id', 'GET', 'CancionApiController', 'getCancionById');
$router->addRoute('canciones', 'POST', 'CancionApiController', 'insertCancion');

$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);