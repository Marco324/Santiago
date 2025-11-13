<?php
// api_actualizar_registro.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok'    => false,
        'error' => 'Método no permitido. Usa POST.'
    ]);
    exit;
}

// Recibir datos del formulario
$idregistro = isset($_POST['idregistroemg']) ? (int)$_POST['idregistroemg'] : 0;
$rms        = isset($_POST['rms'])          ? trim($_POST['rms'])          : '';
$freq       = isset($_POST['frecuencia'])   ? trim($_POST['frecuencia'])   : '';
$vpp        = isset($_POST['vpp'])          ? trim($_POST['vpp'])          : '';
$fecha      = isset($_POST['fecha'])        ? trim($_POST['fecha'])        : '';

$errores = [];
if ($idregistro <= 0) $errores[] = 'ID de registro inválido.';
if ($rms === '')      $errores[] = 'RMS es obligatorio.';
if ($freq === '')     $errores[] = 'Frecuencia es obligatoria.';
if ($vpp === '')      $errores[] = 'Vpp es obligatorio.';
if ($fecha === '')    $errores[] = 'La fecha es obligatoria.';

if ($errores) {
    echo json_encode([
        'ok'    => false,
        'error' => implode(' ', $errores)
    ]);
    exit;
}

// Convertir formato de fecha del input datetime-local a DATETIME MySQL
// Input típico: "2025-11-08T18:30"
$fecha = str_replace('T', ' ', $fecha);
if (strlen($fecha) === 16) {
    $fecha .= ':00';   // -> "YYYY-MM-DD HH:MM:SS"
}

try {
    $pdo = getPDO();

    $sql = "
        UPDATE registroemg
        SET rms = :rms,
            frecuencia = :freq,
            vpp = :vpp,
            fecha = :fecha
        WHERE idregistroemg = :id
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':rms'  => (float)$rms,
        ':freq' => (float)$freq,
        ':vpp'  => (float)$vpp,
        ':fecha'=> $fecha,
        ':id'   => $idregistro
    ]);

    if ($stmt->rowCount() === 0) {
        echo json_encode([
            'ok'   => false,
            'error'=> 'No se actualizó ningún registro. ¿El ID existe?'
        ]);
        exit;
    }

    echo json_encode([
        'ok'  => true,
        'msg' => 'Registro EMG actualizado correctamente.'
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
