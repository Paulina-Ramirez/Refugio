<?php
// PROPUESTA (no está activa). Para activarla: copiar este archivo a la carpeta api/.
// Sigue el mismo estilo que api/admin_crear_producto.php.
// Revisar que los nombres de columna coincidan con la tabla `mascotas` de database.sql.
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->nombre) || empty($data->especie) || empty($data->sexo) || empty($data->edad)) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos obligatorios: nombre, especie, sexo y edad."]);
    exit;
}

$raza        = !empty($data->raza) ? $data->raza : 'Mestizo';
$descripcion = isset($data->descripcion) ? $data->descripcion : '';
$imagen      = !empty($data->imagen_url) ? $data->imagen_url : '';
$estado      = 'Disponible';

try {
    $query = "INSERT INTO mascotas (nombre, especie, raza, edad, sexo, descripcion, imagen_url, estado)
              VALUES (:nombre, :especie, :raza, :edad, :sexo, :descripcion, :imagen_url, :estado)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nombre', $data->nombre);
    $stmt->bindParam(':especie', $data->especie);
    $stmt->bindParam(':raza', $raza);
    $stmt->bindParam(':edad', $data->edad);
    $stmt->bindParam(':sexo', $data->sexo);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':imagen_url', $imagen);
    $stmt->bindParam(':estado', $estado);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["mensaje" => "Mascota agregada correctamente."]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "No se pudo agregar la mascota."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error: " . $e->getMessage()]);
}
?>
