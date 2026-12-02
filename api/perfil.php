<?php
// PROPUESTA (no está activa). Para activarla: copiar este archivo a api/perfil.php
// Devuelve las solicitudes de adopción y los pedidos de un usuario.
// El frontend (perfil.php de la raíz) ya lo consume: GET api/perfil.php?id_usuario=2
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido."]);
    exit;
}

$id_usuario = isset($_GET['id_usuario']) ? (int) $_GET['id_usuario'] : 0;

if ($id_usuario <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el id_usuario."]);
    exit;
}

try {
    // 1. Solicitudes de adopción del usuario (mismas columnas que usa admin_solicitudes.php)
    $stmtSol = $pdo->prepare(
        "SELECT s.id_solicitud, s.fecha_solicitud, s.estado,
                m.nombre AS nombre_mascota, m.especie
         FROM solicitudes_adopcion s
         INNER JOIN mascotas m ON s.id_mascota = m.id_mascota
         WHERE s.id_usuario = :id
         ORDER BY s.fecha_solicitud DESC"
    );
    $stmtSol->bindParam(':id', $id_usuario, PDO::PARAM_INT);
    $stmtSol->execute();
    $solicitudes = $stmtSol->fetchAll(PDO::FETCH_ASSOC);

    // 2. Pedidos del usuario.
    $stmtPed = $pdo->prepare("SELECT * FROM pedidos WHERE id_usuario = :id ORDER BY id_pedido DESC");
    $stmtPed->bindParam(':id', $id_usuario, PDO::PARAM_INT);
    $stmtPed->execute();

    $pedidos = $stmtPed->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode(["solicitudes" => $solicitudes, "pedidos" => $pedidos]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al obtener el perfil: " . $e->getMessage()]);
}
?>