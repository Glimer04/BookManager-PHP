<?php
class Database {
    // Archivo de ejemplo. Para usarlo, renómbralo a database.php y coloque sus credenciales.
    private $host = 'TU_HOST_DE_INFINITYFREE';
    private $dbname = 'TU_NOMBRE_DE_BASE_DE_DATOS';
    private $user = 'TU_USUARIO';
    private $pass = 'TU_CONTRASEÑA';
    private $conn;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
