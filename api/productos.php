<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once 'config/database.php';

try {
    // Hacemos un JOIN para traer el nombre de la categoría en lugar del ID
    $query = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.stock, p.imagen_url, c.nombre as categoria 
              FROM productos p 
              INNER JOIN categorias_productos c ON p.id_categoria = c.id_categoria
              WHERE p.stock > 0"; // Solo mostramos los que tienen stock
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($productos);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al obtener productos: " . $e->getMessage()]);
}
?>