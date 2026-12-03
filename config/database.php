<?php
declare(strict_types=1);

/**
 * Clase de conexión a la base de datos (PDO).
 *
 * Para producción (InfinityFree) cambia únicamente las 4 variables
 * de la sección "CREDENCIALES" por las que te da el panel de hosting.
 */
class Database
{
    // ---------------- CREDENCIALES ----------------
    // Local (XAMPP / WAMP / Laragon):
    private string $host    = 'localhost';
    private string $dbname  = 'dblibreria';
    private string $user    = 'root';
    private string $pass    = '';

    // Remoto (InfinityFree) - descomenta y reemplaza al desplegar:
    // private string $host    = 'sql123.infinityfree.com';
    // private string $dbname  = 'epiz_12345678_dblibreria';
    // private string $user    = 'epiz_12345678';
    // private string $pass    = 'tu_contraseña_remota';
    // ----------------------------------------------

    private ?PDO $conn = null;

    /**
     * Devuelve una instancia de PDO (se crea una sola vez por petición).
     */
    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            try {
                $this->conn = new PDO($dsn, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // sentencias preparadas reales
                ]);
            } catch (PDOException $e) {
                // No exponemos credenciales ni detalles internos al usuario.
                error_log('Error de conexión: ' . $e->getMessage());
                http_response_code(500);
                exit('No se pudo conectar a la base de datos. Revisa config/database.php');
            }
        }
        return $this->conn;
    }
}
