<?php
require_once __DIR__ . '/../models/interprete.model.php';

class InterpreteApiController {
    private $model;

    public function __construct() {
        $this->model = new InterpreteModel();
    }

    // GET /interpretes - Lista todos los intérpretes con ordenamiento
    public function getAllInterpretes($req, $res) {
        $sort = $req->query->sort ?? 'Nombre';
        $order = $req->query->order ?? 'asc';

        $camposValidos = ['Nombre', 'Genero', 'Tipo', 'Pais_Origen', 'FechaInicio'];
        if (!in_array($sort, $camposValidos)) {
            return $res->json('El campo de ordenamiento no es válido', 400);
        }

        if ($order !== 'asc' && $order !== 'desc') {
            return $res->json('El parámetro order solo acepta asc o desc', 400);
        }

        $interpretes = $this->model->getAll($sort, $order);
        return $res->json($interpretes, 200);
    }

    // GET /interpretes/:id - Obtiene un intérprete por su ID
    public function getInterpreteById($req, $res) {
        $id = $req->params->id;
        $interprete = $this->model->get($id);

        if (!$interprete) {
            return $res->json('Intérprete no encontrado', 404);
        }

        return $res->json($interprete, 200);
    }

    // POST /interpretes - Agrega un nuevo intérprete
    public function insertInterprete($req, $res) {
        $body = $req->body;

        if (empty($body->Nombre) || empty($body->Genero) || empty($body->Tipo) ||
            empty($body->Pais_Origen) || empty($body->SelloDiscografico) ||
            empty($body->Imagen) || empty($body->SitioWeb) || empty($body->FechaInicio)) {
            return $res->json('Faltan datos obligatorios', 400);
        }

        $id = $this->model->insert(
            $body->Nombre,
            $body->Genero,
            $body->Tipo,
            $body->Pais_Origen,
            $body->SelloDiscografico,
            $body->Imagen,
            $body->SitioWeb,
            $body->FechaInicio
        );

        return $res->json(['id' => $id, 'mensaje' => 'Intérprete creado correctamente'], 201);
    }

    // PUT /interpretes/:id - Actualiza un intérprete existente
    public function updateInterprete($req, $res) {
        $id = $req->params->id;
        $interprete = $this->model->get($id);

        if (!$interprete) {
            return $res->json('Intérprete no encontrado', 404);
        }

        $body = $req->body;

        if (empty($body->Nombre) || empty($body->Genero) || empty($body->Tipo) ||
            empty($body->Pais_Origen) || empty($body->SelloDiscografico) ||
            empty($body->Imagen) || empty($body->SitioWeb) || empty($body->FechaInicio)) {
            return $res->json('Faltan datos obligatorios', 400);
        }

        $this->model->update(
            $id,
            $body->Nombre,
            $body->Genero,
            $body->Tipo,
            $body->Pais_Origen,
            $body->SelloDiscografico,
            $body->Imagen,
            $body->SitioWeb,
            $body->FechaInicio
        );

        return $res->json(['mensaje' => 'Intérprete actualizado correctamente'], 200);
    }
}