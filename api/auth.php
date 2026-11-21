<?php
// api/auth.php

// 1. Cabeceras para que el navegador entienda que devolvemos JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Incluir la conexión a la base de datos
require_once 'config/database.php';

// 3. Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido. Usa POST."]);
    exit;
}

// 4. Recibir los datos enviados desde el frontend (en formato JSON)
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
    
    $email = $data->email;
    $password = $data->password;

    try {
        // 5. Buscar al usuario en la base de datos por su email
        $query = "SELECT u.id_usuario, u.nombre, u.email, u.password, r.nombre_rol 
                  FROM usuarios u 
                  INNER JOIN roles r ON u.id_rol = r.id_rol 
                  WHERE u.email = :email LIMIT 1";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // 6. Verificar la contraseña
            // NOTA: Por ahora usaremos texto plano para probar, 
            // pero luego lo cambiaremos a password_verify() por seguridad.
            if ($password === $usuario['password']) {
                
                // Login exitoso: Devolvemos los datos del usuario (sin la contraseña)
                http_response_code(200);
                echo json_encode([
                    "mensaje" => "Login exitoso",
                    "usuario" => [
                        "id" => $usuario['id_usuario'],
                        "nombre" => $usuario['nombre'],
                        "email" => $usuario['email'],
                        "rol" => $usuario['nombre_rol']
                    ]
                ]);
            } else {
                // Contraseña incorrecta
                http_response_code(401);
                echo json_encode(["error" => "Contraseña incorrecta"]);
            }
        } else {
            // Usuario no encontrado
            http_response_code(404);
            echo json_encode(["error" => "El correo no está registrado"]);
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["error" => "Error en el servidor: " . $e->getMessage()]);
    }

} else {
    // Faltan datos
    http_response_code(400);
    echo json_encode(["error" => "Por favor, envía email y contraseña"]);
}
?>