<?php
class Tienda {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Obtener todas las tiendas
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM tiendas");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener una tienda por ID (Ahora el ID es un string)
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR); // STR porque es varchar
        $stmt->execute();
        return $stmt->fetch();
    }

    // Crear
    public function create($datos) {
        $stmt = $this->db->prepare("INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :cod_postal, :terminos)");
        $stmt->bindParam(':id', $datos['id_tienda']);
        $stmt->bindParam(':nombre', $datos['nombre_tienda']);
        $stmt->bindParam(':direccion', $datos['direcc_tienda']);
        $stmt->bindParam(':ciudad', $datos['ciudad']);
        $stmt->bindParam(':estado', $datos['estado']);
        $stmt->bindParam(':pais', $datos['pais']);
        $stmt->bindParam(':cod_postal', $datos['cod_postal']);
        $stmt->bindParam(':terminos', $datos['terminos']);
        return $stmt->execute();
    }

    // Actualizar
    public function update($id, $datos) {
        $stmt = $this->db->prepare("UPDATE tiendas SET nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos WHERE id_tienda = :id");
        $stmt->bindParam(':nombre', $datos['nombre_tienda']);
        $stmt->bindParam(':direccion', $datos['direcc_tienda']);
        $stmt->bindParam(':ciudad', $datos['ciudad']);
        $stmt->bindParam(':estado', $datos['estado']);
        $stmt->bindParam(':pais', $datos['pais']);
        $stmt->bindParam(':cod_postal', $datos['cod_postal']);
        $stmt->bindParam(':terminos', $datos['terminos']);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Eliminar
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
?>