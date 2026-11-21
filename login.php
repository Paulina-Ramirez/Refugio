<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Refugio</title>
    <!-- Aquí tu compañera conectará su CSS. Por ahora un estilo básico -->
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .error-msg { color: red; font-size: 14px; text-align: center; margin-top: 10px; display: none; }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <!-- Formulario que tu compañera maquetará -->
        <form id="formLogin">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required placeholder="admin@refugio.com">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="123456">
            </div>
            <button type="submit" id="btnLogin">Entrar</button>
            <div id="mensajeError" class="error-msg"></div>
        </form>
    </div>

    <!-- Conectamos tu archivo de lógica -->
    <script src="assets/js/api.js"></script>
    
    <!-- Script para conectar el formulario con tu función -->
    <script>
        document.getElementById('formLogin').addEventListener('submit', function(e) {
            e.preventDefault(); // Evita que la página se recargue al enviar

            // Capturamos los valores
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = document.getElementById('btnLogin');
            const errorDiv = document.getElementById('mensajeError');

            // Feedback visual para el usuario
            btn.textContent = 'Cargando...';
            btn.disabled = true;
            errorDiv.style.display = 'none';

            // LLAMAMOS A TU FUNCIÓN DEL API.JS
            iniciarSesion(email, password).then(result => {
                // Si falla, reactivamos el botón y mostramos el error
                if (!result.success) {
                    btn.textContent = 'Entrar';
                    btn.disabled = false;
                    errorDiv.textContent = result.error;
                    errorDiv.style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>