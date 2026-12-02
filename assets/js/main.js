// assets/js/main.js
// Apoyo del frontend. No hace peticiones por su cuenta: todo lo que toca la API
// sigue saliendo de api.js. Este archivo se carga DESPUÉS de api.js.

/* ---------- Utilidades ---------- */

// Escapa texto que viene de la base de datos antes de meterlo en innerHTML.
function esc(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));
}

function dinero(n) {
    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(Number(n) || 0);
}

// Imagen de respaldo si imagen_url viene vacía o rota.
const IMG_RESPALDO = 'data:image/svg+xml;utf8,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">' +
    '<rect width="400" height="300" fill="#FFE9A8"/>' +
    '<g fill="#12233B" opacity=".85">' +
    '<ellipse cx="200" cy="186" rx="52" ry="42"/>' +
    '<ellipse cx="136" cy="130" rx="19" ry="26" transform="rotate(-20 136 130)"/>' +
    '<ellipse cx="180" cy="100" rx="19" ry="28"/>' +
    '<ellipse cx="220" cy="100" rx="19" ry="28"/>' +
    '<ellipse cx="264" cy="130" rx="19" ry="26" transform="rotate(20 264 130)"/>' +
    '</g></svg>'
);

function srcImagen(url) {
    return url && String(url).trim() ? esc(url) : IMG_RESPALDO;
}

document.addEventListener('error', (e) => {
    const img = e.target;
    if (img && img.tagName === 'IMG' && !img.dataset.respaldo) {
        img.dataset.respaldo = '1';
        img.src = IMG_RESPALDO;
    }
}, true);

// Avisos flotantes (reemplazan a alert())
function avisar(mensaje, tipo = 'ok') {
    let caja = document.getElementById('avisos');
    if (!caja) {
        caja = document.createElement('div');
        caja.id = 'avisos';
        caja.setAttribute('role', 'status');
        caja.setAttribute('aria-live', 'polite');
        document.body.appendChild(caja);
    }
    const el = document.createElement('div');
    el.className = 'aviso-flotante' + (tipo === 'error' ? ' error' : '');
    el.textContent = mensaje;
    caja.appendChild(el);
    setTimeout(() => el.remove(), 4500);
}

// Diálogo nativo <dialog>: maneja foco, Escape y fondo por sí solo.
function abrirDialogo(html) {
    cerrarDialogo();
    const d = document.createElement('dialog');
    d.id = 'dialogoActivo';
    d.innerHTML = `<div class="dialogo-cuerpo">${html}</div>`;
    d.addEventListener('close', () => d.remove());
    d.addEventListener('click', (e) => { if (e.target === d) d.close(); });
    document.body.appendChild(d);
    d.showModal();
    return d;
}

function cerrarDialogo() {
    const d = document.getElementById('dialogoActivo');
    if (d) d.close();
}

// Dialogo estándar cuando alguien intenta algo que requiere cuenta.
function pedirCuenta(motivo) {
    const d = abrirDialogo(`
        <h2>Primero entra a tu cuenta</h2>
        <p>${esc(motivo)}</p>
        <div class="dialogo-acciones">
            <a class="btn btn-outline" href="registro.php">Crear cuenta</a>
            <a class="btn btn-primary" href="login.php">Iniciar sesión</a>
        </div>
    `);
    return d;
}

/* ---------- Sesión y restricciones por rol ---------- */

// Redirige si no hay sesión o si el rol no alcanza. Devuelve el usuario o null.
function protegerRuta(rolRequerido) {
    const usuario = obtenerUsuarioLogueado();
    if (!usuario) {
        window.location.href = 'login.php';
        return null;
    }
    if (rolRequerido && usuario.rol !== rolRequerido) {
        window.location.href = 'index.php';
        return null;
    }
    return usuario;
}

/* ---------- Navegación ---------- */

// Pinta los enlaces según quién esté logueado y activa el botón de menú en móvil.
function inicializarNavbar(activa) {
    const nav = document.getElementById('navLinks');
    const toggle = document.getElementById('menuToggle');
    if (!nav) return;

    const usuario = obtenerUsuarioLogueado();
    const enlace = (clave, href, texto) =>
        `<a href="${href}"${activa === clave ? ' class="active" aria-current="page"' : ''}>${texto}</a>`;

    let html = enlace('inicio', 'index.php', 'Inicio') +
               enlace('adopciones', 'adopciones.php', 'Adopciones') +
               enlace('tienda', 'tienda.php', 'Tienda');

    if (usuario) {
        if (usuario.rol === 'Admin') html += enlace('admin', 'admin.php', 'Panel');
        html += enlace('perfil', 'perfil.php', 'Mi perfil');
        html += '<button type="button" class="btn-nav-logout" id="btnSalir">Cerrar sesión</button>';
    } else {
        html += enlace('login', 'login.php', 'Iniciar sesión');
        html += '<a href="registro.php" class="btn-nav-primary">Crear cuenta</a>';
    }
    nav.innerHTML = html;

    const salir = document.getElementById('btnSalir');
    if (salir) salir.addEventListener('click', cerrarSesion);

    if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-controls', 'navLinks');
        toggle.addEventListener('click', () => {
            const abierto = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(abierto));
            toggle.textContent = abierto ? 'Cerrar' : 'Menú';
        });
    }
}

/* ---------- Puentes hacia api.js ---------- */
// Las plantillas llaman a estos nombres; api.js usa otros. Aquí se unen.

function resolverSolicitudAdmin(idSolicitud, nuevoEstado, idMascota) {
    return resolverSolicitud(idSolicitud, nuevoEstado, idMascota);
}

function agregarProductoAdmin(p) {
    return agregarProducto(p.nombre, p.precio, p.stock, p.id_categoria, p.descripcion || '', p.imagen_url || '');
}

// api.js todavía no tiene función para crear mascotas. Esta usa api/admin_crear_mascota.php
// (el archivo propuesto está en backend-pendiente/). Si el servidor aún no lo tiene, avisa.
async function agregarMascotaAdmin(m) {
    try {
        const r = await fetch(`${API_URL}/admin_crear_mascota.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(m)
        });
        let data = {};
        try { data = await r.json(); } catch (e) { /* respuesta sin JSON */ }
        if (r.ok) return { success: true, mensaje: data.mensaje || 'Mascota agregada.' };
        if (r.status === 404) return { success: false, error: 'El servidor todavía no tiene admin_crear_mascota.php. Hay que agregarlo en la carpeta api/.' };
        return { success: false, error: data.error || 'No se pudo guardar la mascota.' };
    } catch (e) {
        return { success: false, error: 'Error de conexión.' };
    }
}

// api.js todavía no trae el historial del usuario. Si existe api/perfil.php lo usa;
// si no, devuelve listas vacías y marca disponible:false para que perfil.php avise.
async function obtenerPerfilUsuario(idUsuario) {
    try {
        const r = await fetch(`${API_URL}/perfil.php?id_usuario=${encodeURIComponent(idUsuario)}`);
        if (r.ok) {
            const d = await r.json();
            return { solicitudes: d.solicitudes || [], pedidos: d.pedidos || [], disponible: true };
        }
    } catch (e) {
        console.error('Perfil no disponible:', e);
    }
    return { solicitudes: [], pedidos: [], disponible: false };
}

/* ---------- Piezas de HTML compartidas ---------- */

// Ficha de una mascota. `boton` es el HTML de la acción (cada página pone la suya).
function fichaMascota(m, boton) {
    return `
        <article class="ficha" data-id="${esc(m.id_mascota)}" data-especie="${esc(m.especie)}">
            <img class="ficha-img" src="${srcImagen(m.imagen_url)}" alt="Foto de ${esc(m.nombre)}" loading="lazy">
            <div class="ficha-body">
                <h3>${esc(m.nombre)}</h3>
                <p class="ficha-desc">${esc(m.descripcion || 'Está buscando un hogar responsable.')}</p>
                <dl class="datos">
                    <div><dt>Especie</dt><dd>${esc(m.especie)}</dd></div>
                    <div><dt>Raza</dt><dd>${esc(m.raza || 'Mestizo')}</dd></div>
                    <div><dt>Edad</dt><dd>${esc(m.edad || 'Sin dato')}</dd></div>
                    <div><dt>Sexo</dt><dd>${esc(m.sexo || 'Sin dato')}</dd></div>
                </dl>
                ${boton}
            </div>
        </article>`;
}

function estadoVacio(titulo, texto) {
    return `<div class="estado-vacio"><strong>${esc(titulo)}</strong>${texto}</div>`;
}

/* ---------- Carrito (se guarda en el navegador) ---------- */

const Carrito = {
    clave: 'refugio_carrito',
    leer() {
        try { return JSON.parse(localStorage.getItem(this.clave)) || []; }
        catch (e) { return this._memoria || []; }
    },
    guardar(items) {
        this._memoria = items;
        try { localStorage.setItem(this.clave, JSON.stringify(items)); } catch (e) { /* sin almacenamiento */ }
    },
    vaciar() { this.guardar([]); },
    total(items = this.leer()) {
        return items.reduce((s, i) => s + i.precio * i.cantidad, 0);
    },
    cantidad(items = this.leer()) {
        return items.reduce((s, i) => s + i.cantidad, 0);
    }
};
