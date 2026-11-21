<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once 'config/database.php';

try {
    // Traemos solo las mascotas disponibles para adopción
    $query = "SELECT id_mascota, nombre, especie, raza, edad, sexo, descripcion, imagen_url 
              FROM mascotas 
              WHERE estado = 'Disponible'";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($mascotas);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al obtener mascotas: " . $e->getMessage()]);
}
?>