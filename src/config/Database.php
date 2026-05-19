<?php
/**
 * Database Configuration and Connection
 * Utiliza PDO para comunicação segura com MySQL
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'trab_pelegrin';
    private $username = 'root';
    private $password = '';
    private $connection;

    /**
     * Conectar ao banco de dados
     */
    public function connect() {
        $this->connection = null;

        try {
            $this->connection = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->username,
                $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo 'Erro de Conexão: ' . $e->getMessage();
        }

        return $this->connection;
    }

    /**
     * Obter conexão ativa
     */
    public static function getInstance() {
        static $instance = null;
        if ($instance === null) {
            $db = new self();
            $instance = $db->connect();
        }
        return $instance;
    }
}
