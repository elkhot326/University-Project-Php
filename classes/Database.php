<?php
// PDO Singleton Connection
// Only one database connection is created and reused throughout the app

class Database {
    private static $instance = null;
    private $pdo;

    // Private constructor - prevents direct instantiation
    private function __construct() {
        require_once __DIR__ . '/../config/database.php';

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Return arrays by default
            PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Stop execution and show error (do NOT expose $e->getMessage() in production)
            die("Database connection failed. Please check your config/database.php settings.");
        }
    }

    // Returns the single instance of this class
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Returns the PDO object for running queries
    public function getConnection(): PDO {
        return $this->pdo;
    }
}
