<?php
// api_listar_registros.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getPDO();

    $sql = "
        SELECT 
            r.idregistroemg,
            p.nombre      AS nombre_paciente,
            p.apellidos   AS apellidos_paciente,
            m.nombre      AS musculo,
            r.rms,
            r.frecuencia,
            r.vpp,
            r.fecha
        FROM registroemg r
        JOIN paciente p ON r.idpaciente = p.idpaciente
        JOIN musculo  m ON r.idmusculo  = m.idmusculo
        ORDER BY r.fecha DESC, r.idregistroemg DESC
    ";

    $stmt = $pdo->query($sql);
    $datos = $stmt->fetchAll();

    echo json_encode([
        'ok'   => true,
        'data' => $datos
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
