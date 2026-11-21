<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido."]);
    exit;
}

// Leer los datos de forma robusta
$input = file_get_contents("php://input");
$data = json_decode($input);

// Si json_decode falla (porque no vino como JSON), intentamos leerlo como formulario
if ($data === null) {
    $data = (object) $_POST; 
}

// Validación con mensajes específicos para depurar
if (!isset($data->id_usuario) || empty($data->id_usuario)) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el ID de usuario (id_usuario)."]);
    exit;
}

if (!isset($data->id_mascota) || empty($data->id_mascota)) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el ID de la mascota (id_mascota)."]);
    exit;
}

if (!isset($data->motivo) || empty(trim($data->motivo))) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el motivo de adopción."]);
    exit;
}

// Si pasa las validaciones, asignamos las variables
$id_usuario = $data->id_usuario;
$id_mascota = $data->id_mascota;
$motivo = $data->motivo;

try {
    // Verificar que la mascota siga disponible
    $checkMascota = $pdo->prepare("SELECT estado FROM mascotas WHERE id_mascota = :id_mascota");
    $checkMascota->bindParam(':id_mascota', $id_mascota);
    $checkMascota->execute();
    $mascota = $checkMascota->fetch(PDO::FETCH_ASSOC);

    if (!$mascota) {
        http_response_code(404);
        echo json_encode(["error" => "La mascota no existe."]);
        exit;
    }

    if ($mascota['estado'] !== 'Disponible') {
        http_response_code(400);
        echo json_encode(["error" => "La mascota ya no está disponible para adopción. Su estado actual es: " . $mascota['estado']]);
        exit;
    }

    // Insertar la solicitud
    $query = "INSERT INTO solicitudes_adopcion (motivo, id_usuario, id_mascota) VALUES (:motivo, :id_usuario, :id_mascota)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':motivo', $motivo);
    $stmt->bindParam(':id_usuario', $id_usuario);
    $stmt->bindParam(':id_mascota', $id_mascota);
    
    if ($stmt->execute()) {
        // Cambiar el estado de la mascota a 'En proceso' para que nadie más la solicite
        $updateMascota = $pdo->prepare("UPDATE mascotas SET estado = 'En proceso' WHERE id_mascota = :id_mascota");
        $updateMascota->bindParam(':id_mascota', $id_mascota);
        $updateMascota->execute();

        http_response_code(201);
        echo json_encode(["mensaje" => "Solicitud de adopción enviada correctamente."]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "No se pudo guardar la solicitud en la base de datos."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error en el servidor: " . $e->getMessage()]);
}
?>