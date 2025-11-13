<?php
// api_detalle_registro.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

// Validar que venga el id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'ok'    => false,
        'error' => 'Falta el parámetro idregistroemg.'
    ]);
    exit;
}

try {
    $pdo = getPDO();

    // 1) Datos del registro (join con paciente y músculo)
    $sqlReg = "
        SELECT 
            r.idregistroemg,
            r.rms,
            r.frecuencia,
            r.vpp,
            r.fecha,
            p.idpaciente,
            p.nombre      AS nombre_paciente,
            p.apellidos   AS apellidos_paciente,
            m.idmusculo,
            m.nombre      AS nombre_musculo
        FROM registroemg r
        JOIN paciente p ON r.idpaciente = p.idpaciente
        JOIN musculo  m ON r.idmusculo  = m.idmusculo
        WHERE r.idregistroemg = :id
        LIMIT 1
    ";
    $stmtReg = $pdo->prepare($sqlReg);
    $stmtReg->execute([':id' => $id]);
    $registro = $stmtReg->fetch();

    if (!$registro) {
        http_response_code(404);
        echo json_encode([
            'ok'    => false,
            'error' => 'No se encontró el registro EMG solicitado.'
        ]);
        exit;
    }

    // 2) Serie de valores de EMG
    $sqlVal = "
        SELECT tiempo, valor
        FROM valoresemg
        WHERE idregistroemg = :id
        ORDER BY tiempo ASC
    ";
    $stmtVal = $pdo->prepare($sqlVal);
    $stmtVal->execute([':id' => $id]);
    $valores = $stmtVal->fetchAll();

    echo json_encode([
        'ok'      => true,
        'registro'=> $registro,
        'valores' => $valores
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
