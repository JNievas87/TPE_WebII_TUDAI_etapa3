<?php
require_once __DIR__ . '/../models/cancion.model.php';

class CancionApiController {
    private $model;

    public function __construct() {
        $this->model = new CancionModel();
    }

    // GET /canciones con ordenamiento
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

    if ($artista !== null) {
        // Vino el parámetro artista, verifico que no esté vacío
        if (empty($artista)) {
            return $res->json('El parámetro artista no puede estar vacío', 400);
        }
        // Busco canciones por nombre de artista con ordenamiento
        $canciones = $this->model->getBySingerName($artista, $sort, $order);
        if (empty($canciones)) {
            return $res->json('No se encontraron canciones para ese artista', 404);
        }
    } else {
        // No vino parámetro artista, devuelvo todas las canciones con ordenamiento
        $canciones = $this->model->getAll($sort, $order);
    }

    // Devuelvo las canciones encontradas con 200 OK
    return $res->json($canciones, 200);
}

    //PUT /canciones/:id
    public function updateCancion($req, $res) {

    }


    //GET /canciones/:id
    public function getCancionById($req, $res) {

    }

    //POST /canciones
    public function insertCancion($req, $res) {

    }
}