# Spoti-fail API REST

API REST para consultar y gestionar el catálogo musical de Spoti-fail.

## Cómo consumir la API

1. Clonar el repositorio dentro de la carpeta `htdocs` de XAMPP
2. Iniciar Apache y MySQL desde XAMPP
3. Usar **Postman** para probar los endpoints.

URL base:
```
http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=
```
---

## Base de datos
La base de datos es compartida con el TPE Parte 2. El archivo SQL se encuentra en `db/spoti_fail_web2.sql`.
Se crea automaticamente sola si no existe en el localhost.

## Endpoints de Canciones

### GET /canciones
Retorna el listado de canciones de a 10 por página.

| Parámetro | Descripción | Ejemplo |
|-----------|-------------|---------|
| `artista` | Filtra por nombre de artista | `&artista=Wos` |
| `sort` | Ordena por campo: `Titulo`, `Año`, `Genero`, `Duracion`, `Album`, `Idioma` | `&sort=Año` |
| `order` | Dirección: `asc` o `desc`. Por defecto `asc` | `&order=desc` |
| `page` | Número de página. Por defecto 1 | `&page=2` |

Ejemplos:
```
GET http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones
GET http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones&sort=Año&order=desc
GET http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones&artista=Wos
GET http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones&page=2
```

Respuestas: `200 OK` | `400 Bad Request` | `404 Not Found`

---

### GET /canciones/:id
Retorna una canción por su ID.

Ejemplo:
```
GET http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones/3
```

Respuestas: `200 OK` | `404 Not Found`

---

### POST /canciones
Agrega una nueva canción.

En Postman: `Body → raw → JSON`

```json
{
    "Titulo": "Nueva canción",
    "Duracion": 210,
    "Genero": "Rock",
    "Idioma": "Español",
    "Album": "Nuevo álbum",
    "Portada": "https://...",
    "Año": 2024,
    "ID_Interprete": 1
}
```

Respuestas: `201 Created` | `400 Bad Request` | `404 Not Found`

---

### PUT /canciones/:id
Actualiza todos los datos de una canción existente.

En Postman: `Body → raw → JSON`

Ejemplo:
```
PUT http://localhost/TPE_WebII_TUDAI_etapa3/api_router.php?resource=canciones/3
```

```json
{
    "Titulo": "Canción editada",
    "Duracion": 210,
    "Genero": "Rock",
    "Idioma": "Español",
    "Album": "Álbum editado",
    "Portada": "https://...",
    "Año": 2024,
    "ID_Interprete": 1
}
```

Respuestas: `200 OK` | `400 Bad Request` | `404 Not Found`

---

## Códigos de respuesta
- `200` OK → operación exitosa
- `201` Created → recurso creado
- `400` Bad Request → datos inválidos o faltantes
- `404` Not Found → recurso no encontrado
