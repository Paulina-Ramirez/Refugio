<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - Patitas Felices</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="acceso">
        <aside class="acceso-lado">
            <a href="index.php" class="volver">Volver al inicio</a>
            <h2>Una cuenta, dos formas de ayudar.</h2>
            <p>Con tu cuenta pides adopciones, compras en la tienda solidaria y sigues cada trámite desde tu perfil.</p>
        </aside>

        <main class="acceso-form">
            <div class="login-container">
                <h1>Crear cuenta</h1>
                <form id="formRegistro" novalidate>
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" required autocomplete="name" placeholder="Como quieres que te llamemos">
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" required autocomplete="email" placeholder="tucorreo@ejemplo.com">
                    </div>
                    <div class="form-fila">
                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password" aria-describedby="ayudaPassword">
                        </div>
                        <div class="form-group">
                            <label for="password2">Repite la contraseña</label>
                            <input type="password" id="password2" name="password2" required autocomplete="new-password">
                        </div>
                    </div>
                    <p class="form-ayuda" id="ayudaPassword">Mínimo 6 caracteres.</p>
                    <button type="submit" id="btnRegistro">Crear cuenta</button>
                    <div id="mensajeError" class="error-msg" role="alert"></div>
                    <div id="mensajeExito" class="success-msg" role="status"></div>
                </form>
                <p class="login-alterno">¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
            </div>
        </main>
    </div>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.getElementById('formRegistro').addEventListener('submit', function(e) {
            e.preventDefault();

            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const password2 = document.getElementById('password2').value;
            const btn = document.getElementById('btnRegistro');
            const errorDiv = document.getElementById('mensajeError');
            const exitoDiv = document.getElementById('mensajeExito');

            const mostrarError = (txt) => {
                errorDiv.textContent = txt;
                errorDiv.style.display = 'block';
            };

            errorDiv.style.display = 'none';
            exitoDiv.style.display = 'none';

            // Validaciones del lado del navegador (el servidor valida de nuevo)
            if (!nombre || !email || !password) return mostrarError('Completa todos los campos.');
            if (!/^\S+@\S+\.\S+$/.test(email)) return mostrarError('Escribe un correo válido, por ejemplo nombre@correo.com.');
            if (password.length < 6) return mostrarError('La contraseña necesita al menos 6 caracteres.');
            if (password !== password2) return mostrarError('Las contraseñas no coinciden. Revísalas e inténtalo de nuevo.');

            btn.textContent = 'Creando cuenta…';
            btn.disabled = true;

            registrarUsuario(nombre, email, password).then(result => {
                if (!result.success) {
                    btn.textContent = 'Crear cuenta';
                    btn.disabled = false;
                    mostrarError(result.error);
                    return;
                }
                exitoDiv.textContent = 'Cuenta creada. Te llevamos a iniciar sesión…';
                exitoDiv.style.display = 'block';
                setTimeout(() => { window.location.href = 'login.php'; }, 1500);
            });
        });
    </script>
</body>
</html>
