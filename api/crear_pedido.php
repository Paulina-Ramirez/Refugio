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

$input = file_get_contents("php://input");
$data = json_decode($input);

// Validar que venga el id_usuario y el carrito
if (!isset($data->id_usuario) || empty($data->carrito) || !is_array($data->carrito)) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos: se requiere id_usuario y un array 'carrito'."]);
    exit;
}

$id_usuario = $data->id_usuario;
$carrito = $data->carrito; // Ejemplo: [{id_producto: 1, cantidad: 2}, {id_producto: 3, cantidad: 1}]

try {
    $pdo->beginTransaction(); // Iniciamos transacción para asegurar que todo se guarde o nada

    $total_pedido = 0;
    $detalles = [];

    // 1. Recorrer el carrito para calcular el total y verificar stock
    foreach ($carrito as $item) {
        $id_producto = $item->id_producto;
        $cantidad = $item->cantidad;

        $stmtProd = $pdo->prepare("SELECT precio, stock FROM productos WHERE id_producto = :id");
        $stmtProd->bindParam(':id', $id_producto);
        $stmtProd->execute();
        $producto = $stmtProd->fetch(PDO::FETCH_ASSOC);

        if (!$producto || $producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para el producto ID: " . $id_producto);
        }

        $subtotal = $producto['precio'] * $cantidad;
        $total_pedido += $subtotal;

        // Guardamos los datos temporalmente para insertarlos luego
        $detalles[] = [
            'id_producto' => $id_producto,
            'cantidad' => $cantidad,
            'precio_unitario' => $producto['precio']
        ];
    }

    // 2. Insertar el Pedido Principal
    $queryPedido = "INSERT INTO pedidos (total, id_usuario, estado) VALUES (:total, :id_usuario, 'Pendiente')";
    $stmtPedido = $pdo->prepare($queryPedido);
    $stmtPedido->bindParam(':total', $total_pedido);
    $stmtPedido->bindParam(':id_usuario', $id_usuario);
    $stmtPedido->execute();
    
    // Obtenemos el ID del pedido recién creado
    $id_pedido = $pdo->lastInsertId();

    // 3. Insertar los Detalles y descontar Stock
    foreach ($detalles as $det) {
        // Insertar detalle
        $queryDetalle = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) 
                         VALUES (:id_pedido, :id_producto, :cantidad, :precio)";
        $stmtDetalle = $pdo->prepare($queryDetalle);
        $stmtDetalle->bindParam(':id_pedido', $id_pedido);
        $stmtDetalle->bindParam(':id_producto', $det['id_producto']);
        $stmtDetalle->bindParam(':cantidad', $det['cantidad']);
        $stmtDetalle->bindParam(':precio', $det['precio_unitario']);
        $stmtDetalle->execute();

        // Descontar stock
        $queryStock = "UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :id_producto";
        $stmtStock = $pdo->prepare($queryStock);
        $stmtStock->bindParam(':cantidad', $det['cantidad']);
        $stmtStock->bindParam(':id_producto', $det['id_producto']);
        $stmtStock->execute();
    }

    $pdo->commit(); // Si todo salió bien, confirmamos los cambios en la BD

    http_response_code(201);
    echo json_encode(["mensaje" => "Pedido creado exitosamente", "id_pedido" => $id_pedido, "total" => $total_pedido]);

} catch (Exception $e) {
    $pdo->rollBack(); // Si algo falla, deshacemos todo
    http_response_code(400);
    echo json_encode(["error" => $e->getMessage()]);
}
?>