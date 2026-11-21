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

// En un sistema real, aquí verificarías el Token JWT para asegurar que es Admin.
// Por ahora, recibimos los datos directamente.
if (!empty($data->id_solicitud) && !empty($data->nuevo_estado) && !empty($data->id_mascota)) {
    
    $id_solicitud = $data->id_solicitud;
    $nuevo_estado = $data->nuevo_estado; // 'Aprobada' o 'Rechazada'
    $id_mascota = $data->id_mascota;

    try {
        $pdo->beginTransaction(); // Iniciamos transacción para que se hagan ambas cosas o ninguna

        // 1. Actualizar la solicitud
        $query1 = "UPDATE solicitudes_adopcion SET estado = :nuevo_estado WHERE id_solicitud = :id_solicitud";
        $stmt1 = $pdo->prepare($query1);
        $stmt1->bindParam(':nuevo_estado', $nuevo_estado);
        $stmt1->bindParam(':id_solicitud', $id_solicitud);
        $stmt1->execute();

        // 2. Si se aprueba, la mascota pasa a "Adoptado". Si se rechaza, vuelve a "Disponible".
        $estado_mascota = ($nuevo_estado === 'Aprobada') ? 'Adoptado' : 'Disponible';
        
        $query2 = "UPDATE mascotas SET estado = :estado_mascota WHERE id_mascota = :id_mascota";
        $stmt2 = $pdo->prepare($query2);
        $stmt2->bindParam(':estado_mascota', $estado_mascota);
        $stmt2->bindParam(':id_mascota', $id_mascota);
        $stmt2->execute();

        $pdo->commit(); // Confirmamos los cambios

        http_response_code(200);
        echo json_encode(["mensaje" => "Solicitud " . $nuevo_estado . " correctamente."]);

    } catch (PDOException $e) {
        $pdo->rollBack(); // Si algo falla, deshacemos todo
        http_response_code(500);
        echo json_encode(["error" => "Error al procesar la solicitud: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos obligatorios."]);
}
?>