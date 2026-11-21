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

if (!empty($data->nombre) && !empty($data->email) && !empty($data->password)) {
    
    $nombre = $data->nombre;
    $email = $data->email;
    $password = $data->password; // Luego la encriptaremos
    $id_rol = 2; // 2 = Cliente por defecto

    try {
        // Verificar si el email ya existe
        $checkEmail = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = :email");
        $checkEmail->bindParam(':email', $email);
        $checkEmail->execute();

        if ($checkEmail->rowCount() > 0) {
            http_response_code(400);
            echo json_encode(["error" => "El correo ya está registrado."]);
            exit;
        }

        // Insertar nuevo usuario
        $query = "INSERT INTO usuarios (nombre, email, password, id_rol) VALUES (:nombre, :email, :password, :id_rol)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':id_rol', $id_rol);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["mensaje" => "Usuario registrado exitosamente"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "No se pudo registrar el usuario"]);
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["error" => "Error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos obligatorios"]);
}
?>