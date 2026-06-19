<?php
    // Crea (firma) un JWT a partir de un payload (los datos que querés guardar en el token,
    // por ejemplo el id y el usuario que se logueó)
    function createJWT($payload) {
        // --- HEADER ---
        // Todo JWT tiene un header que dice qué tipo de token es y qué algoritmo de firma usa.
        // 'typ' => 'JWT' es fijo, 'alg' => 'HS256' indica que la firma usa HMAC-SHA256
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);

        // --- PAYLOAD ---
        // El payload son los datos "útiles" del token (en nuestro caso: id, user, exp)
        // Ojo: el payload NO está encriptado, solo codificado. Cualquiera puede leerlo
        // (por eso nunca hay que poner contraseñas ahí adentro)
        $payload = json_encode($payload);

        // --- BASE64URL ---
        // JWT no usa Base64 normal, usa una variante "URL-safe" porque el token va
        // a viajar en headers HTTP y los caracteres +, / y = pueden romper esa transmisión.
        // Por eso se reemplazan por -, _ y se sacan los = (padding)
        $header = base64_encode($header);
        $header = str_replace(['+', '/', '='], ['-', '_', ''], $header);
        $payload = base64_encode($payload);
        $payload = str_replace(['+', '/', '='], ['-', '_', ''], $payload);

        // --- FIRMA ---
        // Acá está la parte que GARANTIZA que el token no fue modificado.
        // Se toma el header y el payload (ya codificados) unidos por un punto,
        // y se les aplica HMAC-SHA256 con una clave secreta ('mi1secreto').
        // Esa clave SOLO la conoce el servidor. Si alguien intenta cambiar el
        // payload (por ejemplo, poner otro id de usuario), la firma ya no va a coincidir.
        $signature = hash_hmac('sha256', $header . "." . $payload, 'mi1secreto', true);
        $signature = base64_encode($signature);
        $signature = str_replace(['+', '/', '='], ['-', '_', ''], $signature);

        // --- TOKEN FINAL ---
        // El JWT final tiene 3 partes separadas por puntos: header.payload.firma
        // Ejemplo: eyJhbGciOiJIUzI1NiJ9.eyJpZCI6MX0.4f9c3...
        $jwt = $header . "." . $payload . "." . $signature;
        return $jwt;
    }

    // Valida un JWT recibido y devuelve el payload si es válido, o null si no lo es
    function validateJWT($jwt) {
        // Separo el token en sus 3 partes por el punto
        $jwt = explode('.', $jwt);

        // Si no tiene exactamente 3 partes, no es un JWT válido (alguien lo mandó mal o corrupto)
        if (count($jwt) != 3) {
            return null;
        }
        $header = $jwt[0];
        $payload = $jwt[1];
        $signature = $jwt[2];

        // --- RECALCULAR LA FIRMA ---
        // Vuelvo a calcular la firma con el mismo algoritmo y la misma clave secreta,
        // usando el header y payload que llegaron en el token
        $valid_signature = hash_hmac('sha256', $header . "." . $payload, 'mi1secreto', true);
        $valid_signature = base64_encode($valid_signature);
        $valid_signature = str_replace(['+', '/', '='], ['-', '_', ''], $valid_signature);

        // --- COMPARAR FIRMAS ---
        // Si la firma que viene en el token NO es igual a la que acabo de calcular,
        // significa que el token fue alterado (o está mal firmado) → lo rechazo
        if ($signature != $valid_signature) {
            return null;
        }

        // Si la firma es válida, decodifico el payload para poder leer sus datos
        $payload = base64_decode($payload);
        $payload = json_decode($payload);

        // --- CHEQUEO DE EXPIRACIÓN ---
        // 'exp' es un timestamp (fecha en segundos). Si ya pasó, el token venció
        // y lo rechazo aunque la firma sea correcta
        if ($payload->exp < time()) {
            return null;
        }

        // Si llegó hasta acá: la firma es correcta Y no expiró → token válido
        // Devuelvo el payload para que el resto de la app sepa quién es el usuario
        return $payload;
    }