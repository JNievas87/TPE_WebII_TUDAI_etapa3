<?php

require_once __DIR__ . '/jwt.php';

// Este middleware se ejecuta en TODAS las requests (porque Middleware::match()
// siempre devuelve true), antes de que el router busque qué ruta corresponde.
// Su trabajo es: si viene un token válido, identificar al usuario y guardarlo
// en $request->user. Si no viene token o es inválido, simplemente deja
// $request->user en null y NO bloquea la request acá.
class JWTMiddleware extends Middleware {
    public function run($request, $response) {
        
        // $_SERVER['HTTP_AUTHORIZATION'] es donde PHP guarda el header
        // "Authorization: Bearer xxxxx" que mandó el cliente (Postman).
        // Uso '?? ""' por si ese header no vino, así no hay un error de PHP
        // por intentar acceder a una clave que no existe.
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? ''; // "Bearer un.token.firma"

        // Separo el string por espacio: "Bearer abc.def.ghi" → ["Bearer", "abc.def.ghi"]
        $auth_header = explode(' ', $auth_header);

        // Si no quedaron exactamente 2 partes, el header está mal formado o vacío
        // → no hay token que validar, dejo $request->user como estaba (null) y corto acá
        if (count($auth_header) != 2) {
            return;
        }

        // El estándar JWT exige que el header diga "Bearer <token>".
        // Si no empieza con "Bearer", no lo tomo como válido
        if ($auth_header[0] != 'Bearer') {
            return;
        }

        // Extraigo solo el token (la segunda parte)
        $jwt = $auth_header[1];

        // Valido el token con la función que vimos antes.
        // Si es válido, devuelve el payload (objeto con id, user, exp);
        // si no, devuelve null.
        // Esto se guarda en $request->user para que los controllers
        // puedan chequear "¿hay un usuario autenticado o no?"
        $request->user = validateJWT($jwt);
    }
}