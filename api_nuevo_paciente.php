<?php
// api_nuevo_paciente.php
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

$nombre    = isset($_POST['nombre'])    ? trim($_POST['nombre'])    : '';
$apellidos = isset($_POST['apellidos']) ? trim($_POST['apellidos']) : '';
$idcat     = isset($_POST['idcategoria']) ? (int)$_POST['idcategoria'] : 0;
$tel       = isset($_POST['telefono'])  ? trim($_POST['telefono'])  : '';

$errores = [];
if ($nombre === '')    $errores[] = 'El nombre es obligatorio.';
if ($apellidos === '') $errores[] = 'Los apellidos son obligatorios.';
if ($idcat === 0)      $errores[] = 'Debes seleccionar una categoría.';

if ($errores) {
    echo json_encode([
        'ok' => false,
        'error' => implode(' ', $errores)
    ]);
    exit;
}

try {
    $pdo = getPDO();

    $sql = "
        INSERT INTO paciente (nombre, apellidos, idcategoria, telefono_contacto)
        VALUES (:nombre, :apellidos, :idcat, :tel)
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'    => $nombre,
        ':apellidos' => $apellidos,
        ':idcat'     => $idcat,
        ':tel'       => $tel
    ]);

    echo json_encode([
        'ok'   => true,
        'msg'  => 'Paciente registrado correctamente.'
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
