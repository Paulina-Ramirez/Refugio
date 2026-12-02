<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración - Patitas Felices</title>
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
            <h1>Panel de administración</h1>
            <p>Resuelve solicitudes de adopción y agrega productos a la tienda.</p>
        </div>

        <h2 class="seccion-titulo-menor">Solicitudes de adopción recibidas</h2>
        <div class="resumen" id="resumenAdmin" hidden></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Solicitante</th>
                        <th>Mascota</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaAdminSolicitudes">
                    <tr><td colspan="6">Cargando solicitudes…</td></tr>
                </tbody>
            </table>
        </div>

        <div class="paneles">
        <div class="panel-form">
            <h2>Agregar mascota en adopción</h2>
            <form id="formNuevaMascota">
                <div class="form-group">
                    <label for="mascNombre">Nombre</label>
                    <input type="text" id="mascNombre" required placeholder="Ej. Canela">
                </div>
                <div class="form-fila">
                    <div class="form-group">
                        <label for="mascEspecie">Especie</label>
                        <select id="mascEspecie" required>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mascSexo">Sexo</label>
                        <select id="mascSexo" required>
                            <option value="Hembra">Hembra</option>
                            <option value="Macho">Macho</option>
                        </select>
                    </div>
                </div>
                <div class="form-fila">
                    <div class="form-group">
                        <label for="mascRaza">Raza</label>
                        <input type="text" id="mascRaza" placeholder="Ej. Labrador o Mestizo">
                    </div>
                    <div class="form-group">
                        <label for="mascEdad">Edad</label>
                        <input type="text" id="mascEdad" required placeholder="Ej. 2 años o 8 meses">
                    </div>
                </div>
                <div class="form-group">
                    <label for="mascDescripcion">Descripción</label>
                    <textarea id="mascDescripcion" rows="3" placeholder="Carácter, cuidados, con quién convive bien..."></textarea>
                </div>
                <div class="form-group">
                    <label for="mascImagen">Enlace de la foto (opcional)</label>
                    <input type="url" id="mascImagen" placeholder="https://...">
                </div>
                <button type="submit" class="btn btn-secondary btn-block">Guardar mascota</button>
                <div id="adminMascMsg" class="success-msg" role="status"></div>
            </form>
        </div>

        <div class="panel-form">
            <h2>Agregar producto al catálogo</h2>
            <form id="formNuevoProducto">
                <div class="form-group">
                    <label for="prodNombre">Nombre del producto</label>
                    <input type="text" id="prodNombre" required placeholder="Ej. Cama acolchada mediana">
                </div>
                <div class="form-group">
                    <label for="prodCategoria">Categoría</label>
                    <select id="prodCategoria" required>
                        <option value="1">Alimentos</option>
                        <option value="2">Juguetes</option>
                        <option value="3">Accesorios</option>
                        <option value="4">Higiene y Salud</option>
                    </select>
                </div>
                <div class="form-fila">
                    <div class="form-group">
                        <label for="prodPrecio">Precio (MXN)</label>
                        <input type="number" id="prodPrecio" step="0.01" min="1" required placeholder="250.00">
                    </div>
                    <div class="form-group">
                        <label for="prodStock">Stock inicial</label>
                        <input type="number" id="prodStock" min="0" required placeholder="10">
                    </div>
                </div>
                <div class="form-group">
                    <label for="prodDescripcion">Descripción</label>
                    <textarea id="prodDescripcion" rows="2" placeholder="Detalles del producto..."></textarea>
                </div>
                <div class="form-group">
                    <label for="prodImagen">Enlace de la imagen</label>
                    <input type="url" id="prodImagen" placeholder="https://...">
                </div>
                <button type="submit" class="btn btn-secondary btn-block">Guardar producto</button>
                <div id="adminProdMsg" class="success-msg" role="status"></div>
            </form>
        </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Patitas Felices. Administración del refugio.</p>
        </div>
    </footer>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        async function cargarSolicitudes() {
            const lista = (await obtenerSolicitudesAdmin()) || [];
            const tbody = document.getElementById('tablaAdminSolicitudes');
            const resumen = document.getElementById('resumenAdmin');

            if (lista.length === 0) {
                resumen.hidden = true;
                tbody.innerHTML = '<tr><td colspan="6">Todavía no hay solicitudes. Cuando alguien pida una adopción aparecerá aquí.</td></tr>';
                return;
            }

            const pendientes = lista.filter(s => s.estado === 'Pendiente').length;
            resumen.hidden = false;
            resumen.innerHTML = `
                <div class="resumen-item"><strong>${pendientes}</strong>por resolver</div>
                <div class="resumen-item"><strong>${lista.length}</strong>en total</div>`;

            tbody.innerHTML = lista.map(s => {
                const pendiente = s.estado === 'Pendiente';
                const cls = s.estado === 'Aprobada' ? 'badge-aprobada' : (s.estado === 'Rechazada' ? 'badge-rechazada' : 'badge-pendiente');

                return `
                    <tr>
                        <td data-label="ID">#${esc(s.id_solicitud)}</td>
                        <td data-label="Solicitante"><span><strong>${esc(s.nombre_usuario)}</strong><span class="nota-celda">${esc(s.email)}</span></span></td>
                        <td data-label="Mascota">${esc(s.nombre_mascota)} (${esc(s.especie)})</td>
                        <td data-label="Motivo">${esc(s.motivo)}</td>
                        <td data-label="Estado"><span class="badge ${cls}">${esc(s.estado)}</span></td>
                        <td data-label="Acciones">
                            ${pendiente ? `
                                <div class="acciones">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="procesarSolicitud(${Number(s.id_solicitud)}, 'Aprobada', ${Number(s.id_mascota)})">Aprobar</button>
                                    <button type="button" class="btn btn-outline btn-sm" onclick="procesarSolicitud(${Number(s.id_solicitud)}, 'Rechazada', ${Number(s.id_mascota)})">Rechazar</button>
                                </div>
                            ` : '<span class="nota-celda">Resuelta</span>'}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function procesarSolicitud(idSolicitud, nuevoEstado, idMascota) {
            const res = await resolverSolicitudAdmin(idSolicitud, nuevoEstado, idMascota);
            if (!res.success) {
                avisar(res.error, 'error');
                return;
            }
            avisar(res.mensaje);
            cargarSolicitudes();
        }

        document.addEventListener('DOMContentLoaded', async () => {
            const admin = protegerRuta('Admin');
            if (!admin) return;

            inicializarNavbar('admin');
            await cargarSolicitudes();

            document.getElementById('formNuevaMascota').addEventListener('submit', async (e) => {
                e.preventDefault();
                const msg = document.getElementById('adminMascMsg');
                const res = await agregarMascotaAdmin({
                    nombre: document.getElementById('mascNombre').value.trim(),
                    especie: document.getElementById('mascEspecie').value,
                    sexo: document.getElementById('mascSexo').value,
                    raza: document.getElementById('mascRaza').value.trim() || 'Mestizo',
                    edad: document.getElementById('mascEdad').value.trim(),
                    descripcion: document.getElementById('mascDescripcion').value.trim(),
                    imagen_url: document.getElementById('mascImagen').value.trim()
                });

                msg.className = res.success ? 'success-msg' : 'error-msg';
                msg.textContent = res.success ? res.mensaje : res.error;
                msg.style.display = 'block';
                if (res.success) e.target.reset();
            });

            document.getElementById('formNuevoProducto').addEventListener('submit', async (e) => {
                e.preventDefault();
                const msg = document.getElementById('adminProdMsg');
                const res = await agregarProductoAdmin({
                    nombre: document.getElementById('prodNombre').value.trim(),
                    id_categoria: Number(document.getElementById('prodCategoria').value),
                    precio: Number(document.getElementById('prodPrecio').value),
                    stock: Number(document.getElementById('prodStock').value),
                    descripcion: document.getElementById('prodDescripcion').value.trim(),
                    imagen_url: document.getElementById('prodImagen').value.trim()
                });

                if (!res.success) {
                    msg.className = 'error-msg';
                    msg.textContent = res.error;
                    msg.style.display = 'block';
                    return;
                }

                msg.className = 'success-msg';
                msg.textContent = res.mensaje;
                msg.style.display = 'block';
                e.target.reset();
            });
        });
    </script>
</body>
</html>
