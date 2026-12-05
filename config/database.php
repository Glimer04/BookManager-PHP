<?php
class Database {
    // ⚠️ CAMBIA ESTOS DATOS POR LOS DE INFINITYFREE
    private $host = 'sql212.infinityfree.com'; // Busca tu "MySQL Hostname" en el panel
    private $dbname = 'if0_43608137_dblibreria'; // Tu "Database Name" (suele ser tu usuario + _dblibreria)
    private $user = 'if0_43608137'; // Tu "MySQL Username"
    private $pass = 'Colocar aqui tu contraseña'; // La contraseña que pusiste al crear la BD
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
