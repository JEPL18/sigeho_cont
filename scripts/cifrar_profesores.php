<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Solo por consola.');
}

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require APP_PATH . '/config/database.php';

$conn->exec("ALTER TABLE profesores MODIFY cedula VARCHAR(255) NOT NULL, MODIFY nombre VARCHAR(255) NOT NULL");
$conn->exec("ALTER TABLE bitacora MODIFY usuario_id INT DEFAULT NULL");

function yaCifrado($valor) {
    if ($valor === null || $valor === '') return false;
    $descifrado = descifrar_secreto($valor);
    if ($descifrado === false || $descifrado === null || $descifrado === '') return false;
    return preg_match('/^[\p{L}\p{N} .\-]+$/u', $descifrado) === 1;
}

$filas = $conn->query("SELECT id, cedula, nombre FROM profesores")->fetchAll(PDO::FETCH_ASSOC);
$cifrados = 0;
$omitidos = 0;
foreach ($filas as $fila) {
    $cedula_cifrada = yaCifrado($fila['cedula']);
    $nombre_cifrado = yaCifrado($fila['nombre']);
    if ($cedula_cifrada && $nombre_cifrado) {
        $omitidos++;
        continue;
    }
    $nueva_cedula = $cedula_cifrada ? $fila['cedula'] : cifrar_secreto($fila['cedula']);
    $nuevo_nombre = $nombre_cifrado ? $fila['nombre'] : cifrar_secreto($fila['nombre']);
    $stmt = $conn->prepare("UPDATE profesores SET cedula = ?, nombre = ? WHERE id = ?");
    $stmt->execute([$nueva_cedula, $nuevo_nombre, $fila['id']]);
    $cifrados++;
}

echo "Profesores cifrados: $cifrados\n";
echo "Profesores ya cifrados (sin cambios): $omitidos\n";
echo "Total: " . count($filas) . "\n";
try {
    require_once APP_PATH . '/models/Bitacora.php';
    (new Bitacora($conn))->registrar(null, "Cifrado de profesores por consola: $cifrados cifrados, $omitidos ya cifrados.");
    echo "Registrado en bitácora.\n";
} catch (Exception $e) {
    echo "Aviso: no se pudo registrar en bitácora.\n";
}
