<?php
class Database {
    // DATOS PARA INFINITYFREE
    private $host = 'sql212.infinityfree.com'; // Datos de "MySQL Hostname" en el panel
    private $dbname = 'if0_43608137_dblibreria'; // Datos de "Database Name" 
    private $user = 'if0_43608137'; // Datos de "MySQL Username"
    private $pass = 'Coloca aqui tu contraseña'; // La contraseña que genera al crear la BD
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
