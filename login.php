<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Patitas Felices</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="acceso">
        <aside class="acceso-lado">
            <a href="index.php" class="volver">Volver al inicio</a>
            <h2>Qué bueno verte de nuevo.</h2>
            <p>Entra para pedir una adopción, hacer pedidos y ver cómo va tu solicitud.</p>
        </aside>

        <main class="acceso-form">
            <div class="login-container">
                <h1>Iniciar sesión</h1>
                <form id="formLogin">
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" required autocomplete="email" placeholder="tucorreo@ejemplo.com">
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" id="btnLogin">Entrar</button>
                    <div id="mensajeError" class="error-msg" role="alert"></div>
                </form>
                <p class="login-alterno">¿Todavía no tienes cuenta? <a href="registro.php">Crear cuenta</a></p>
            </div>
        </main>
    </div>

    <!-- Conectamos tu archivo de lógica -->
    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>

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
            btn.textContent = 'Entrando…';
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
