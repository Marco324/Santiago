<?php
// api_catalogos_registroemg.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getPDO();

    // Pacientes
    $stmtPac = $pdo->query("
        SELECT idpaciente, nombre, apellidos
        FROM paciente
        ORDER BY apellidos, nombre
    ");
    $pacientes = $stmtPac->fetchAll();

    // Músculos
    $stmtMus = $pdo->query("
        SELECT idmusculo, nombre
        FROM musculo
        ORDER BY nombre
    ");
    $musculos = $stmtMus->fetchAll();

    echo json_encode([
        'ok'        => true,
        'pacientes' => $pacientes,
        'musculos'  => $musculos
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
