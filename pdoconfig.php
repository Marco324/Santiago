<?php
// pdoconfig.php
// Config de conexión a MySQL con PDO, centralizada.

$DB_HOST    = "localhost";
$DB_NAME    = "emg_clinica";  // Cambia al nombre real de tu BD
$DB_USER    = "root";
$DB_PASS    = "rootroot";
$DB_CHARSET = "utf8mb4";

/**
 * Devuelve un objeto PDO listo para usar.
 * Solo crea la conexión cuando se llama a esta función.
 */
function getPDO() {
    static $pdo = null;

    if ($pdo === null) {
        global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $DB_CHARSET;

        $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'ok'    => false,
                'error' => 'Error de conexión a la base de datos: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    return $pdo;
}
