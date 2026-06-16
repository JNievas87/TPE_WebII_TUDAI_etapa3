<?php
require_once __DIR__ . '/../models/cancion.model.php';
require_once __DIR__ . '/../models/interprete.model.php';

class CancionApiController {
    private $modelCancion;
    private $modelInterprete;

    public function __construct() {
        $this->modelCancion = new CancionModel();
        $this->modelInterprete = new InterpreteModel();
    }

    // GET /canciones con ordenamiento y paginación
    public function getAllCanciones($req, $res) {
        // Capturo los parámetros de la URL
        $artista = $req->query->artista ?? null;
        $sort = $req->query->sort ?? 'Titulo'; // campo de ordenamiento por defecto
        $order = $req->query->order ?? 'asc';  // dirección de orden por defecto

        // Campos válidos para ordenar, evita inyección SQL o campos inexistentes
        $camposValidos = ['Titulo', 'Año', 'Genero', 'Duracion', 'Album', 'Idioma'];
        if (!in_array($sort, $camposValidos)) {
            return $res->json('El campo de ordenamiento no es válido', 400);
        }

        // Valido que el order sea asc o desc
        if ($order !== 'asc' && $order !== 'desc') {
            return $res->json('El parámetro order solo acepta asc o desc', 400);
        }

        // Paginación - límite fijo - solo el usuario puede cambiar la página
        $limit = 10;
        $page = $req->query->page ?? 1;

        // Si el usuario intenta mandar limit, error
        if (isset($req->query->limit)) {
            return $res->json('El límite de resultados no es configurable', 400);
        }

        // Valido que page sea un número positivo
        if ($page < 1) {
            return $res->json('El número de página debe ser mayor a 0', 400);
        }

        $offset = ($page - 1) * $limit;

        if ($artista !== null) {
            // Vino el parámetro artista, verifico que no esté vacío
            if (empty($artista)) {
                return $res->json('El parámetro artista no puede estar vacío', 400);
            }
            // Busco canciones por nombre de artista con ordenamiento y paginación
            $canciones = $this->modelCancion->getBySingerName($artista, $sort, $order, $limit, $offset);
            if (empty($canciones)) {
                return $res->json('No se encontraron canciones para ese artista', 404);
            }
        } else {
            // No vino parámetro artista, devuelvo todas las canciones con ordenamiento y paginación
            $canciones = $this->modelCancion->getAll($sort, $order, $limit, $offset);
        }

        // Devuelvo las canciones encontradas con 200 OK
        return $res->json($canciones, 200);
    }

    // PUT /canciones/:id
    public function updateCancion($req, $res) {
        // Obtiene el ID de la canción desde la URL
        $id = $req->params->id;

        // Verifico que la canción exista
        $cancion = $this->modelCancion->get($id);
        if (!$cancion) {
            return $res->json("La canción con id=$id no existe", 404);
        }

        // Valida y captura cada campo que llega en el body
        if (!isset($req->body->Titulo) || empty($req->body->Titulo)) {
            return $res->json('Falta completar el título', 400);
        }
        if (!isset($req->body->Duracion) || empty($req->body->Duracion)) {
            return $res->json('Falta completar la duración', 400);
        }
        if (!isset($req->body->Genero) || empty($req->body->Genero)) {
            return $res->json('Falta completar el género', 400);
        }
        if (!isset($req->body->Idioma) || empty($req->body->Idioma)) {
            return $res->json('Falta completar el idioma', 400);
        }
        if (!isset($req->body->Album) || empty($req->body->Album)) {
            return $res->json('Falta completar el álbum', 400);
        }
        if (!isset($req->body->Portada) || empty($req->body->Portada)) {
            return $res->json('Falta completar la portada', 400);
        }
        if (!isset($req->body->Año) || empty($req->body->Año)) {
            return $res->json('Falta completar el año', 400);
        }
        if (!isset($req->body->ID_Interprete) || empty($req->body->ID_Interprete)) {
            return $res->json('Falta completar el intérprete', 400);
        }

        // Asigno los valores
        $titulo = $req->body->Titulo;
        $duracion = $req->body->Duracion;
        $genero = $req->body->Genero;
        $idioma = $req->body->Idioma;
        $album = $req->body->Album;
        $portada = $req->body->Portada;
        $anio = $req->body->Año;
        $id_interprete = $req->body->ID_Interprete;

        // Verifica que el intérprete exista
        $interprete = $this->modelInterprete->get($id_interprete);
        if (!$interprete) {
            return $res->json("El intérprete con id=$id_interprete no existe", 404);
        }

        // Actualiza la canción
        $this->modelCancion->update($id, $titulo, $duracion, $genero, $idioma, $album, $portada, $anio, $id_interprete);

        // Devuelve la canción actualizada con 200 OK
        $cancion = $this->modelCancion->get($id);
        return $res->json($cancion, 200);
    }

    // GET /canciones/:id
    public function getCancionById($req, $res) {

    }

    // POST /canciones
    public function insertCancion($req, $res) {

    }
}