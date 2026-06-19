# Spoti-fail REST API

Este repositorio contiene una API REST simple para gestionar el catálogo de canciones de Spoti-fail.

## Qué hay en este proyecto

- `api_router.php` - Entry point para los endpoints de la API.
- `app/controllers/` - Controladores, por ejemplo `cancion.api.controller.php`.
- `app/models/` - Modelos, por ejemplo `cancion.model.php`.
- `libs/router/` - Librería ligera de ruteo usada por este proyecto.
- `libs/jwt.php` - Funciones para crear y validar tokens JWT.
- `db/` - Script SQL para crear la base de datos y tablas iniciales.
- `.htaccess`: reglas apache para soportar URL semánticas

## Librería de ruteo

Este proyecto usa una librería interna para rutear peticiones ubicada en `libs/router/`.
Consulta la documentación de la librería de ruteo aquí:

[libs/router/README.md](libs/router/README.md)

## Autenticación

Los endpoints POST y PUT requieren un token JWT. Para obtenerlo, hacer login en `/login`.
El token se envía en el header `Authorization: Bearer <token>`.

- POST /login — login, devuelve un token

## API de Canciones

API RESTful simple para la gestión de canciones.
Permite **listar, obtener, crear y actualizar** canciones mediante distintos endpoints HTTP.

---

## Endpoints

- GET /canciones — listar canciones (admite `?sort=`, `?order=`, `?artista=`)
- GET /canciones/:id — ver una canción
- POST /canciones — agregar una canción (requiere token)
- PUT /canciones/:id — modificar una canción (requiere token)