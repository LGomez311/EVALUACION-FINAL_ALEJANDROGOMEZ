<?php
class Database {
    private $host = '127.0.0.1';
    private $dbname = 'gasolinera';
    private $user = 'root';
    private $pass = '';

    public function conectar() {
        try {
            $pdo = new PDO('mysql:host='.$this->host.';dbname='.$this->dbname.';charset=utf8mb4', $this->user, $this->pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die('Error en la conexión: ' . $e->getMessage());
        }
    }
}
?>