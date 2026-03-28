<?php

class Database {
    private static $instance = null;
    private $connection;
    private $host;
    private $dbname;
    private $username;
    private $password;
    private $connected = false;
    private $error = '';

    private function __construct() {
        $this->loadEnvFile();
        
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->dbname = getenv('DB_NAME') ?: 'AirlineReservationSystem';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';

        $this->connect();
    }

    private function loadEnvFile(): void {
        $envPath = __DIR__ . '/.env';
        if (!file_exists($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            if (strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (!array_key_exists($key, $_ENV)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    private function connect(): void {
        try {
            $this->connection = new mysqli($this->host, $this->username, $this->password, $this->dbname);
            
            if ($this->connection->connect_error) {
                throw new Exception($this->connection->connect_error);
            }
            
            $this->connection->set_charset("utf8mb4");
            $this->connected = true;
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            $this->connected = false;
        }
    }

    public function getConnection(): ?mysqli {
        return $this->connected ? $this->connection : null;
    }

    public function isConnected(): bool {
        return $this->connected;
    }

    public function getError(): string {
        return $this->error;
    }

    public function beginTransaction(): bool {
        if (!$this->connected) return false;
        return $this->connection->begin_transaction();
    }

    public function commit(): bool {
        if (!$this->connected) return false;
        return $this->connection->commit();
    }

    public function rollback(): bool {
        if (!$this->connected) return false;
        return $this->connection->rollback();
    }

    public function query(string $sql) {
        if (!$this->connected) return null;
        return $this->connection->query($sql);
    }

    public function prepare(string $sql) {
        if (!$this->connected) return null;
        return $this->connection->prepare($sql);
    }

    public function escape(string $value): string {
        if (!$this->connected) return $value;
        return $this->connection->real_escape_string($value);
    }

    public function getLastError(): string {
        return $this->connected ? $this->connection->error : 'Not connected';
    }

    public function getLastInsertId(): int {
        return $this->connected ? $this->connection->insert_id : 0;
    }
}

$db = Database::getInstance();
$db_connected = $db->isConnected();

if (!$db_connected) {
    error_log("Database connection failed: " . $db->getError());
}