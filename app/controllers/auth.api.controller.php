<?php
require_once __DIR__ . '/../models/usuario.model.php';
require_once __DIR__ . '/../../libs/jwt/jwt.php';

class AuthApiController {
    private $modelUsuario;

    public function __construct() {
        $this->modelUsuario = new UsuarioModel();
    }

  // POST /login
    public function login($req, $res) {
    // Forzamos la conversión a array asociativo por si las moscas
    $body = json_decode(json_encode($req->body), true);
    

    if (empty($body['user']) || empty($body['password'])) {
        return $res->json('Faltan usuario o contraseña', 400);
    }

    $usuario = $this->modelUsuario->getByUser($body['user']);

    // Verifico que el usuario exista y que la contraseña matchee
    if (!$usuario || !password_verify($body['password'], $usuario->password)) {
        return $res->json('Usuario o contraseña incorrectos', 401);
    }

    // Genero el token
    $token = createJWT([
        'id' => $usuario->ID_Usuario,
        'user' => $usuario->user,
        'exp' => time() + 3600 
    ]);

    return $res->json(['token' => $token], 200);
}

}