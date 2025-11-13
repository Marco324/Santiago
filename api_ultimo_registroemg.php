<?php
// api_ultimo_registroemg.php
// Devuelve el último idregistroemg existente en la tabla registroemg

require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getPDO();

    $sql = "
        SELECT idregistroemg
        FROM registroemg
        ORDER BY idregistroemg DESC
        LIMIT 1
    ";

    $stmt = $pdo->query($sql);
    $row  = $stmt->fetch();

    if (!$row) {
        // No hay registros aún en la tabla
        echo json_encode([
            'ok'             => false,
            'error'          => 'No hay registros EMG en la tabla.',
            'idregistroemg'  => null
        ]);
        exit;
    }

    echo json_encode([
        'ok'             => true,
        'idregistroemg'  => (int)$row['idregistroemg']
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
