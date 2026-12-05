<?php
class Titulo {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Ahora getAll puede recibir un término de búsqueda (opcional)
    public function getAll($buscar = '') {
        if ($buscar) {
            $query = "SELECT t.*, p.nombre_pub FROM titulos t 
                      LEFT JOIN publicadores p ON t.id_pub = p.id_pub 
                      WHERE t.titulo LIKE :buscar OR t.id_titulo LIKE :buscar";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':buscar' => "%$buscar%"]);
        } else {
            $query = "SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON t.id_pub = p.id_pub";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($datos) {
        $stmt = $this->db->prepare("INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, notas, fecha_pub, contrato) VALUES (:id, :titulo, :tipo, :id_pub, :precio, :notas, :fecha_pub, :contrato)");
        $stmt->bindParam(':id', $datos['id_titulo']);
        $stmt->bindParam(':titulo', $datos['titulo']);
        $stmt->bindParam(':tipo', $datos['tipo']);
        $stmt->bindParam(':id_pub', $datos['id_pub']);
        $stmt->bindParam(':precio', $datos['precio']);
        $stmt->bindParam(':notas', $datos['notas']);
        $stmt->bindParam(':fecha_pub', $datos['fecha_pub']);
        $stmt->bindParam(':contrato', $datos['contrato']);
        return $stmt->execute();
    }

    public function update($id, $datos) {
        $stmt = $this->db->prepare("UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio, notas = :notas, fecha_pub = :fecha_pub, contrato = :contrato WHERE id_titulo = :id");
        $stmt->bindParam(':titulo', $datos['titulo']);
        $stmt->bindParam(':tipo', $datos['tipo']);
        $stmt->bindParam(':id_pub', $datos['id_pub']);
        $stmt->bindParam(':precio', $datos['precio']);
        $stmt->bindParam(':notas', $datos['notas']);
        $stmt->bindParam(':fecha_pub', $datos['fecha_pub']);
        $stmt->bindParam(':contrato', $datos['contrato']);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function getAllPublicadores() {
        $stmt = $this->db->prepare("SELECT * FROM publicadores");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>