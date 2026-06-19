<?php
require_once __DIR__ . '/model.php';
 
class UsuarioModel extends Model {
 
    public function __construct() {
        parent::__construct();
    }
 
    // Busca un usuario por su nombre de usuario
    public function getByUser($user) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE user = ?');
        $query->execute([$user]);
        return $query->fetch(PDO::FETCH_OBJ);
    }
}
 