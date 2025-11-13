<?php
// api_nuevo_registroemg.php
require_once 'pdoconfig.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'error' => 'Método no permitido. Usa POST.'
    ]);
    exit;
}

$idpaciente = isset($_POST['idpaciente']) ? (int)$_POST['idpaciente'] : 0;
$idmusculo  = isset($_POST['idmusculo'])  ? (int)$_POST['idmusculo']  : 0;
$rms        = isset($_POST['rms'])        ? trim($_POST['rms'])       : '';
$freq       = isset($_POST['frecuencia']) ? trim($_POST['frecuencia']): '';
$vpp        = isset($_POST['vpp'])        ? trim($_POST['vpp'])       : '';
$fecha      = isset($_POST['fecha'])      ? trim($_POST['fecha'])     : '';

$errores = [];
if ($idpaciente === 0) $errores[] = 'Selecciona un paciente.';
if ($idmusculo === 0)  $errores[] = 'Selecciona un músculo.';
if ($rms === '')       $errores[] = 'RMS es obligatorio.';
if ($freq === '')      $errores[] = 'Frecuencia es obligatoria.';
if ($vpp === '')       $errores[] = 'Vpp es obligatorio.';
if ($fecha === '')     $errores[] = 'La fecha es obligatoria.';

if ($errores) {
    echo json_encode([
        'ok' => false,
        'error' => implode(' ', $errores)
    ]);
    exit;
}

// Si viene de <input type="datetime-local">, normalmente trae formato "YYYY-MM-DDTHH:MM"
// MySQL espera "YYYY-MM-DD HH:MM:SS"
$fecha = str_replace('T', ' ', $fecha);
if (strlen($fecha) === 16) {
    $fecha .= ":00";
}

try {
    $pdo = getPDO();

    $sql = "
        INSERT INTO registroemg (rms, frecuencia, vpp, idmusculo, fecha, idpaciente)
        VALUES (:rms, :freq, :vpp, :idmusculo, :fecha, :idpaciente)
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':rms'        => (float)$rms,
        ':freq'       => (float)$freq,
        ':vpp'        => (float)$vpp,
        ':idmusculo'  => $idmusculo,
        ':fecha'      => $fecha,
        ':idpaciente' => $idpaciente
    ]);

    echo json_encode([
        'ok'   => true,
        'msg'  => 'Registro EMG guardado correctamente.'
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
