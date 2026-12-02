<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil - Patitas Felices</title>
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
        <div class="perfil-cabecera">
            <div class="avatar" id="perfilAvatar" aria-hidden="true">?</div>
            <div>
                <h1 id="perfilNombre">Mi perfil</h1>
                <p id="perfilCorreo">Cargando información de cuenta…</p>
            </div>
        </div>

        <div id="perfilAviso" class="aviso" role="status" hidden>
            Todavía no se puede mostrar tu historial. Cuando el servidor lo habilite, tus solicitudes y pedidos aparecerán aquí.
        </div>

        <h2 class="seccion-titulo-menor">Mis solicitudes de adopción</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Mascota</th>
                        <th>Especie</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="tablaMisSolicitudes">
                    <tr><td colspan="5">Cargando solicitudes…</td></tr>
                </tbody>
            </table>
        </div>

        <h2 class="seccion-titulo-menor">Historial de pedidos en tienda</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="tablaMisPedidos">
                    <tr><td colspan="4">Cargando pedidos…</td></tr>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Patitas Felices. Área personal del usuario.</p>
        </div>
    </footer>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const usuario = protegerRuta();
            if (!usuario) return;

            inicializarNavbar('perfil');
            document.getElementById('perfilNombre').textContent = 'Hola, ' + usuario.nombre;
            document.getElementById('perfilCorreo').textContent = `${usuario.email}. Rol: ${usuario.rol}`;
            document.getElementById('perfilAvatar').textContent = (usuario.nombre || '?').trim().charAt(0).toUpperCase();

            const datos = await obtenerPerfilUsuario(usuario.id);
            document.getElementById('perfilAviso').hidden = datos.disponible !== false;

            const tbodySol = document.getElementById('tablaMisSolicitudes');
            if (datos.solicitudes.length === 0) {
                tbodySol.innerHTML = '<tr><td colspan="5">Aún no has enviado solicitudes. Mira a quién puedes <a href="adopciones.php"><strong>adoptar</strong></a>.</td></tr>';
            } else {
                tbodySol.innerHTML = datos.solicitudes.map(s => {
                    const cls = s.estado === 'Aprobada' ? 'badge-aprobada' : (s.estado === 'Rechazada' ? 'badge-rechazada' : 'badge-pendiente');
                    return `
                        <tr>
                            <td data-label="Folio">#${esc(s.id_solicitud)}</td>
                            <td data-label="Mascota"><strong>${esc(s.nombre_mascota)}</strong></td>
                            <td data-label="Especie">${esc(s.especie)}</td>
                            <td data-label="Fecha">${esc(s.fecha_solicitud)}</td>
                            <td data-label="Estado"><span class="badge ${cls}">${esc(s.estado)}</span></td>
                        </tr>
                    `;
                }).join('');
            }

            const tbodyPed = document.getElementById('tablaMisPedidos');
            if (datos.pedidos.length === 0) {
                tbodyPed.innerHTML = '<tr><td colspan="4">Aún no has hecho pedidos. La <a href="tienda.php"><strong>tienda</strong></a> te espera.</td></tr>';
            } else {
                tbodyPed.innerHTML = datos.pedidos.map(p => `
                    <tr>
                        <td data-label="Pedido">#${esc(p.id_pedido)}</td>
                        <td data-label="Fecha">${esc(p.fecha)}</td>
                        <td data-label="Total"><strong>${dinero(p.total)}</strong></td>
                        <td data-label="Estado"><span class="badge badge-pendiente">${esc(p.estado)}</span></td>
                    </tr>
                `).join('');
            }
        });
    </script>
</body>
</html>
