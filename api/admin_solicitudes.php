<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once 'config/database.php';

try {
    // Traemos la solicitud, los datos del usuario y los datos de la mascota
    $query = "SELECT s.id_solicitud, s.fecha_solicitud, s.motivo, s.estado, s.id_mascota,
                     u.nombre as nombre_usuario, u.email, 
                     m.nombre as nombre_mascota, m.especie
              FROM solicitudes_adopcion s
              INNER JOIN usuarios u ON s.id_usuario = u.id_usuario
              INNER JOIN mascotas m ON s.id_mascota = m.id_mascota
              ORDER BY s.fecha_solicitud DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $solicitudes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($solicitudes);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al obtener solicitudes: " . $e->getMessage()]);
}
?>