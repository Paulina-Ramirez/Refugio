<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->nombre) || !isset($data->precio) || !isset($data->stock) || !isset($data->id_categoria)) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos obligatorios del producto."]);
    exit;
}

try {
    $query = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen_url, id_categoria) 
              VALUES (:nombre, :descripcion, :precio, :stock, :imagen_url, :id_categoria)";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nombre', $data->nombre);
    
    // La descripción y la imagen son opcionales
    $descripcion = isset($data->descripcion) ? $data->descripcion : '';
    $stmt->bindParam(':descripcion', $descripcion);
    
    $stmt->bindParam(':precio', $data->precio);
    $stmt->bindParam(':stock', $data->stock);
    
    $imagen = isset($data->imagen_url) ? $data->imagen_url : 'https://via.placeholder.com/150';
    $stmt->bindParam(':imagen_url', $imagen);
    
    $stmt->bindParam(':id_categoria', $data->id_categoria);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["mensaje" => "Producto agregado exitosamente"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "No se pudo agregar el producto."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error: " . $e->getMessage()]);
}
?>