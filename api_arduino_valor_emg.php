<?php
// api_arduino_valor_emg.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Solo se permite POST']);
    exit;
}

$idregistro = isset($_POST['idregistroemg']) ? (int)$_POST['idregistroemg'] : 0;
$tiempo     = isset($_POST['tiempo']) ? (float)$_POST['tiempo'] : null;
$valor      = isset($_POST['valor'])  ? (float)$_POST['valor']  : null;

if ($idregistro <= 0 || $tiempo === null || $valor === null) {
    echo json_encode(['ok' => false, 'error' => 'Datos incompletos']);
    exit;
}

try {
    $pdo = getPDO();

    // Verificar que el registro existe y el token coincide
    $stmt = $pdo->prepare("
        SELECT idregistroemg
        FROM registroemg
        WHERE idregistroemg = :id 
        LIMIT 1
    ");
    $stmt->execute([
        ':id'    => $idregistro
    ]);

    if (!$stmt->fetch()) {
        echo json_encode(['ok' => false, 'error' => 'Registro inválido']);
        exit;
    }

    // Insertar el punto EMG
    $stmt2 = $pdo->prepare("
        INSERT INTO valoresemg (tiempo, valor, idregistroemg)
        VALUES (:tiempo, :valor, :idregistroemg)
    ");
    $stmt2->execute([
        ':tiempo'        => $tiempo,
        ':valor'         => $valor,
        ':idregistroemg' => $idregistro
    ]);

    echo json_encode(['ok' => true]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
