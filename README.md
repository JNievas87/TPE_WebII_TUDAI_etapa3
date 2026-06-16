# Spoti-fail API REST

API REST pública para consultar y gestionar el catálogo musical de Spoti-fail.

## Requisitos
- Apache y MySQL (recomendado XAMPP)
- PHP 8.0 o superior

## Instalación
1. Clonar el repositorio dentro de la carpeta `htdocs` de XAMPP
2. Iniciar Apache y MySQL desde XAMPP
3. Acceder a `http://localhost/<nombre-carpeta>/`

> La base de datos se crea automáticamente en el primer acceso.

## Base de datos
La base de datos es compartida con el TPE Parte 2. El archivo SQL se encuentra en `db/spoti_fail_web2.sql`.

## Endpoints

### GET /canciones
Retorna el listado de canciones paginado de a 10 por página.

**Parámetros opcionales:**
| Parámetro | Tipo | Descripción | Ejemplo |
|-----------|------|-------------|---------|
| `artista` | string | Filtra canciones por nombre de artista | `?artista=Wos` |
| `sort` | string | Campo por el que ordenar. Valores válidos: `Titulo`, `Año`, `Genero`, `Duracion`, `Album`, `Idioma` | `?sort=Año` |
| `order` | string | Dirección del orden: `asc` o `desc`. Por defecto `asc` | `?order=desc` |
| `page` | int | Número de página. Por defecto 1 | `?page=2` |

**Ejemplos:**
```
GET /canciones
GET /canciones?sort=Año&order=desc
GET /canciones?artista=Wos
GET /canciones?artista=Wos&sort=Año&order=desc
GET /canciones?page=2
GET /canciones?page=2&sort=Titulo&order=asc
```

**Respuestas:**
- `200 OK` → listado de canciones en formato JSON
- `400 Bad Request` → parámetro inválido
- `404 Not Found` → no se encontraron canciones para el artista indicado

---

### GET /canciones/:id
Retorna una canción por su ID.

**Parámetros de ruta:**
| Parámetro | Tipo | Descripción |
|-----------|------|-------------|
| `id` | int | ID de la canción |

**Ejemplos:**
```
GET /canciones/3
```

**Respuestas:**
- `200 OK` → canción en formato JSON
- `404 Not Found` → la canción no existe

---

### POST /canciones
Agrega una nueva canción.

**Body (JSON):**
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

**Respuestas:**
- `201 Created` → canción creada en formato JSON
- `400 Bad Request` → faltan datos obligatorios
- `404 Not Found` → el intérprete no existe

---

### PUT /canciones/:id
Actualiza todos los datos de una canción existente.

**Parámetros de ruta:**
| Parámetro | Tipo | Descripción |
|-----------|------|-------------|
| `id` | int | ID de la canción a modificar |

**Body (JSON):**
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

**Respuestas:**
- `200 OK` → canción actualizada en formato JSON
- `400 Bad Request` → faltan datos obligatorios
- `404 Not Found` → la canción o el intérprete no existe

---

## Códigos de respuesta
- **200** OK → operación exitosa
- **201** Created → recurso creado exitosamente
- **400** Bad Request → datos inválidos o faltantes
- **404** Not Found → recurso no encontrado