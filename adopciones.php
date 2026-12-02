<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopciones - Patitas Felices</title>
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

    <main id="contenido" class="container">
        <div class="page-header">
            <h1>Mascotas en adopción</h1>
            <p>Pide la adopción con tu cuenta. El refugio revisa cada solicitud antes de aprobarla.</p>
        </div>

        <div class="filter-bar" id="filtrosMascotas" role="group" aria-label="Filtrar por especie"></div>

        <!-- CONTENEDOR VACÍO -->
        <div id="contenedor-mascotas" class="grid-mascotas">
            <p class="estado-vacio">Buscando mascotas…</p>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Patitas Felices. Refugio de animales y tienda de productos (proyecto académico).</p>
        </div>
    </footer>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        let mascotas = [];
        let filtroEspecie = 'Todas';

        function pintarFiltros() {
            const especies = ['Todas', ...new Set(mascotas.map(m => m.especie).filter(Boolean))];
            const barra = document.getElementById('filtrosMascotas');
            barra.hidden = especies.length <= 2;
            barra.innerHTML = especies.map(e =>
                `<button type="button" class="filter-chip${e === filtroEspecie ? ' active' : ''}" data-especie="${esc(e)}" aria-pressed="${e === filtroEspecie}">${esc(e === 'Todas' ? 'Todas' : e + 's')}</button>`
            ).join('');
        }

        function pintarMascotas() {
            const contenedor = document.getElementById('contenedor-mascotas');
            const lista = filtroEspecie === 'Todas' ? mascotas : mascotas.filter(m => m.especie === filtroEspecie);

            if (lista.length === 0) {
                contenedor.innerHTML = estadoVacio(
                    'No hay mascotas disponibles por ahora',
                    'Cuando el refugio publique nuevas fichas aparecerán aquí. Mientras tanto, puedes apoyar desde la <a href="tienda.php">tienda</a>.'
                );
                return;
            }

            contenedor.innerHTML = lista.map(m => fichaMascota(m,
                `<button type="button" class="btn btn-primary btn-block" data-adoptar="${esc(m.id_mascota)}">Pedir adopción</button>`
            )).join('');
        }

        function abrirSolicitud(m) {
            const usuario = obtenerUsuarioLogueado();
            if (!usuario) {
                pedirCuenta(`Para pedir la adopción de ${m.nombre} necesitas una cuenta. Así podrás seguir tu solicitud desde tu perfil.`);
                return;
            }

            const d = abrirDialogo(`
                <h2>Adoptar a ${esc(m.nombre)}</h2>
                <p>Cuéntanos qué hogar le ofrecerías. El refugio lee tu respuesta antes de aprobar.</p>
                <form id="formAdopcion">
                    <div class="form-group">
                        <label for="motivoAdopcion">Tus motivos</label>
                        <textarea id="motivoAdopcion" rows="4" required minlength="10" placeholder="Vivimos en casa con patio, tenemos tiempo para pasearlo..."></textarea>
                    </div>
                    <div id="errorAdopcion" class="error-msg" role="alert"></div>
                    <div class="dialogo-acciones">
                        <button type="button" class="btn btn-outline" id="cancelarAdopcion">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="enviarAdopcion">Enviar solicitud</button>
                    </div>
                </form>
            `);

            d.querySelector('#motivoAdopcion').focus();
            d.querySelector('#cancelarAdopcion').addEventListener('click', cerrarDialogo);
            d.querySelector('#formAdopcion').addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = d.querySelector('#enviarAdopcion');
                const error = d.querySelector('#errorAdopcion');
                const motivo = d.querySelector('#motivoAdopcion').value.trim();

                btn.disabled = true;
                btn.textContent = 'Enviando…';
                error.style.display = 'none';

                const res = await solicitarAdopcion(usuario.id, m.id_mascota, motivo);
                if (!res.success) {
                    btn.disabled = false;
                    btn.textContent = 'Enviar solicitud';
                    error.textContent = res.error;
                    error.style.display = 'block';
                    return;
                }

                cerrarDialogo();
                avisar('Solicitud enviada. Puedes seguirla en tu perfil.');
                // la mascota pasa a "En proceso", así que ya no se lista
                mascotas = mascotas.filter(x => x.id_mascota !== m.id_mascota);
                pintarFiltros();
                pintarMascotas();
            });
        }

        document.addEventListener('DOMContentLoaded', async () => {
            inicializarNavbar('adopciones');
            mascotas = (await obtenerMascotas()) || [];
            pintarFiltros();
            pintarMascotas();

            document.getElementById('filtrosMascotas').addEventListener('click', (e) => {
                const chip = e.target.closest('[data-especie]');
                if (!chip) return;
                filtroEspecie = chip.dataset.especie;
                pintarFiltros();
                pintarMascotas();
            });

            document.getElementById('contenedor-mascotas').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-adoptar]');
                if (!btn) return;
                const m = mascotas.find(x => String(x.id_mascota) === btn.dataset.adoptar);
                if (m) abrirSolicitud(m);
            });
        });
    </script>
</body>
</html>
