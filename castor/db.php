<?php
// db.php — Database Configuration
// Change these to match your server settings

define('DB_HOST', 'localhost');
define('DB_NAME', 'castor_retreat');
define('DB_USER', 'root');       // ← your MySQL username
define('DB_PASS', '');           // ← your MySQL password
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In production, log this and show a friendly message
            error_log('DB Connection Error: ' . $e->getMessage());
            die('<p style="font-family:sans-serif;padding:40px;color:#c0392b;">
                 <strong>Database connection failed.</strong><br>
                 Please check your db.php configuration and ensure MySQL is running.<br>
                 Error: ' . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}
