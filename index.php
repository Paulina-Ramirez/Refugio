<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Refugio de perros y gatos con adopciones en línea y una tienda solidaria. Lo que compras paga su comida y su atención médica.">
    <title>Patitas Felices - Refugio de Animales y Tienda con Causa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a class="skip" href="#contenido">Saltar al contenido</a>

    <header class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand">
                <svg class="brand-mark" viewBox="0 0 28 28" aria-hidden="true"><circle cx="14" cy="14" r="13" fill="#FFB81C" stroke="#12233B" stroke-width="2"/><g fill="#12233B"><ellipse cx="14" cy="17.5" rx="4.2" ry="3.4"/><ellipse cx="8.6" cy="13.6" rx="1.7" ry="2.2"/><ellipse cx="19.4" cy="13.6" rx="1.7" ry="2.2"/><ellipse cx="11.2" cy="10.2" rx="1.6" ry="2.2"/><ellipse cx="16.8" cy="10.2" rx="1.6" ry="2.2"/></g></svg>
                Patitas <span>Felices</span>
            </a>
            <button type="button" id="menuToggle" class="menu-toggle" aria-label="Abrir menú">Menú</button>
            <nav id="navLinks" class="nav-links" aria-label="Principal"></nav>
        </div>
    </header>

    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-texto">
                <h1>Perros y gatos rescatados buscan casa.</h1>
                <p>Elige a quien quieras conocer y envía tu solicitud desde aquí. Lo que compres en la tienda va directo a su comida y a su atención médica.</p>
                <div class="hero-actions">
                    <a href="adopciones.php" class="btn btn-primary">Ver mascotas en adopción</a>
                    <a href="tienda.php" class="btn btn-outline">Ir a la tienda</a>
                </div>
            </div>
        </div>
    </section>

    <main id="contenido" class="container">
        <section class="seccion" aria-labelledby="tituloNuevos">
            <div class="seccion-cabecera">
                <h2 id="tituloNuevos">Recién llegados</h2>
                <p>Ellos esperan que alguien pregunte por ellos.</p>
            </div>
            <div id="preview-mascotas" class="grid-mascotas">
                <p class="estado-vacio">Cargando mascotas…</p>
            </div>
            <a href="adopciones.php" class="link-mas">Ver todas las mascotas</a>
        </section>

        <section class="seccion" aria-labelledby="tituloPasos">
            <div class="seccion-cabecera">
                <h2 id="tituloPasos">Así se adopta aquí</h2>
                <p>Ningún animal está a la venta. Cada adopción pasa por una solicitud que revisa el refugio.</p>
            </div>
            <ol class="pasos">
                <li>
                    <div>
                        <h3>Elige a quien quieras conocer</h3>
                        <p>Mira las fichas y escoge a la mascota que mejor encaje con tu casa.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h3>Cuéntanos qué hogar le ofrecerías</h3>
                        <p>Con tu cuenta envías la solicitud y explicas tus motivos.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h3>Sigue tu solicitud</h3>
                        <p>En tu perfil ves si está pendiente, aprobada o rechazada.</p>
                    </div>
                </li>
            </ol>
        </section>

        <section class="banda-tienda" aria-labelledby="tituloTienda">
            <div>
                <h2 id="tituloTienda">Una tienda con causa</h2>
                <p>Alimento, juguetes y accesorios. Cada compra paga el cuidado de los animales del refugio.</p>
            </div>
            <a href="tienda.php" class="btn">Ir a la tienda</a>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Patitas Felices. Refugio de animales y tienda de productos.</p>
        </div>
    </footer>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            inicializarNavbar('inicio');
            const mascotas = (await obtenerMascotas()) || [];
            const contenedor = document.getElementById('preview-mascotas');
            const destacadas = mascotas.slice(0, 3);

            if (destacadas.length === 0) {
                contenedor.innerHTML = estadoVacio('Pronto habrá nuevos peluditos', 'Vuelve en unos días o pasa por la <a href="tienda.php">tienda</a> mientras tanto.');
                return;
            }

            contenedor.innerHTML = destacadas.map(m =>
                fichaMascota(m, '<a href="adopciones.php" class="btn btn-outline btn-block">Conocer más</a>')
            ).join('');
        });
    </script>
</body>
</html>
