<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Patitas Felices</title>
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
            <h1>Tienda solidaria</h1>
            <p>Alimento, juguetes y accesorios. Lo que pagas se usa en el cuidado de los animales del refugio.</p>
        </div>

        <div class="shop-layout">
            <section aria-label="Productos">
                <div class="filter-bar" id="filtrosTienda" role="group" aria-label="Filtrar por categoría"></div>

                <!-- ESTE ES EL CONTENEDOR VACÍO DONDE SE INYECTARÁN LOS PRODUCTOS -->
                <div id="contenedor-productos" class="grid-productos">
                    <p class="estado-vacio">Cargando productos…</p>
                </div>
            </section>

            <aside class="cart-panel" id="carrito" aria-labelledby="tituloCarrito">
                <h2 id="tituloCarrito">Tu carrito</h2>
                <div id="carritoItems"></div>
                <div class="cart-total" id="carritoTotalFila" hidden>
                    <span>Total</span>
                    <span id="carritoTotal">$0.00</span>
                </div>
                <button type="button" id="btnPedido" class="btn btn-primary btn-block" hidden>Hacer pedido</button>
            </aside>
        </div>
    </main>

    <a class="cart-fab" id="carritoFab" href="#carrito" hidden>
        <span id="fabTexto">Ver carrito</span>
        <span id="fabTotal"></span>
    </a>

    <footer class="footer">
        <div class="container">
            <p>Patitas Felices. Refugio de animales y tienda de productos (proyecto académico).</p>
        </div>
    </footer>

    <!-- Conectamos tu lógica -->
    <script src="assets/js/api.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        let productos = [];
        let categoriaActiva = 'Todos';

        /* ---------- Productos ---------- */

        function pintarFiltros() {
            const cats = ['Todos', ...new Set(productos.map(p => p.categoria).filter(Boolean))];
            const barra = document.getElementById('filtrosTienda');
            barra.hidden = cats.length <= 2;
            barra.innerHTML = cats.map(c =>
                `<button type="button" class="filter-chip${c === categoriaActiva ? ' active' : ''}" data-cat="${esc(c)}" aria-pressed="${c === categoriaActiva}">${esc(c)}</button>`
            ).join('');
        }

        function pintarProductos() {
            const contenedor = document.getElementById('contenedor-productos');
            const lista = categoriaActiva === 'Todos' ? productos : productos.filter(p => p.categoria === categoriaActiva);

            if (lista.length === 0) {
                contenedor.innerHTML = estadoVacio(
                    'No hay productos disponibles por ahora',
                    'Estamos reponiendo el inventario. Mientras tanto, conoce a los <a href="adopciones.php">animales en adopción</a>.'
                );
                return;
            }

            contenedor.innerHTML = lista.map(prod => {
                const stock = Number(prod.stock);
                return `
                    <article class="producto">
                        <img class="producto-img" src="${srcImagen(prod.imagen_url)}" alt="${esc(prod.nombre)}" loading="lazy">
                        <div class="producto-body">
                            <span class="producto-cat">${esc(prod.categoria)}</span>
                            <h3>${esc(prod.nombre)}</h3>
                            <p class="producto-desc">${esc(prod.descripcion)}</p>
                            <div class="producto-pie">
                                <p class="precio">${dinero(prod.precio)}</p>
                                <p class="stock${stock <= 5 ? ' poco' : ''}">${stock <= 5 ? `Quedan ${stock}` : `${stock} disponibles`}</p>
                                <button type="button" class="btn btn-outline btn-block" data-agregar="${esc(prod.id_producto)}">Agregar al carrito</button>
                            </div>
                        </div>
                    </article>`;
            }).join('');
        }

        /* ---------- Carrito ---------- */

        function agregar(id) {
            const prod = productos.find(p => String(p.id_producto) === String(id));
            if (!prod) return;
            const items = Carrito.leer();
            const item = items.find(i => String(i.id_producto) === String(id));
            const stock = Number(prod.stock);

            if (item) {
                if (item.cantidad >= stock) { avisar(`Solo hay ${stock} de ${prod.nombre}.`, 'error'); return; }
                item.cantidad++;
            } else {
                items.push({ id_producto: prod.id_producto, nombre: prod.nombre, precio: Number(prod.precio), cantidad: 1, stock });
            }
            Carrito.guardar(items);
            pintarCarrito();
        }

        function cambiarCantidad(id, delta) {
            const items = Carrito.leer();
            const item = items.find(i => String(i.id_producto) === String(id));
            if (!item) return;
            item.cantidad = Math.min(item.stock, item.cantidad + delta);
            Carrito.guardar(items.filter(i => i.cantidad > 0));
            pintarCarrito();
        }

        function quitar(id) {
            Carrito.guardar(Carrito.leer().filter(i => String(i.id_producto) !== String(id)));
            pintarCarrito();
        }

        function pintarCarrito() {
            const items = Carrito.leer();
            const lista = document.getElementById('carritoItems');
            const hayItems = items.length > 0;

            lista.innerHTML = hayItems ? items.map(i => `
                <div class="cart-item">
                    <strong>${esc(i.nombre)}</strong>
                    <span class="cart-item-precio">${dinero(i.precio * i.cantidad)}</span>
                    <div class="cart-qty">
                        <button type="button" data-menos="${esc(i.id_producto)}" aria-label="Quitar una unidad de ${esc(i.nombre)}">−</button>
                        <span aria-label="Cantidad">${i.cantidad}</span>
                        <button type="button" data-mas="${esc(i.id_producto)}" aria-label="Agregar una unidad de ${esc(i.nombre)}"${i.cantidad >= i.stock ? ' disabled' : ''}>+</button>
                    </div>
                    <button type="button" class="cart-quitar" data-quitar="${esc(i.id_producto)}">Quitar</button>
                </div>
            `).join('') : '<p class="cart-vacio">Aún no agregas nada. Elige un producto y aparecerá aquí.</p>';

            document.getElementById('carritoTotalFila').hidden = !hayItems;
            document.getElementById('btnPedido').hidden = !hayItems;
            document.getElementById('carritoTotal').textContent = dinero(Carrito.total(items));

            const fab = document.getElementById('carritoFab');
            fab.hidden = !hayItems;
            document.body.classList.toggle('con-carrito', hayItems);
            document.getElementById('fabTexto').textContent = `Ver carrito (${Carrito.cantidad(items)})`;
            document.getElementById('fabTotal').textContent = dinero(Carrito.total(items));
        }

        // Ajusta lo guardado a lo que realmente hay en la tienda (precio, stock, productos agotados)
        function reconciliarCarrito() {
            const ajustado = Carrito.leer().map(i => {
                const prod = productos.find(p => String(p.id_producto) === String(i.id_producto));
                if (!prod) return null;
                const stock = Number(prod.stock);
                return { ...i, precio: Number(prod.precio), stock, cantidad: Math.min(i.cantidad, stock) };
            }).filter(Boolean);
            Carrito.guardar(ajustado);
        }

        async function cargarProductos() {
            productos = (await obtenerProductos()) || [];
            reconciliarCarrito();
            pintarFiltros();
            pintarProductos();
            pintarCarrito();
        }

        async function hacerPedido() {
            const items = Carrito.leer();
            if (items.length === 0) return;

            const usuario = obtenerUsuarioLogueado();
            if (!usuario) {
                pedirCuenta('Para hacer un pedido necesitamos saber quién eres. Con tu cuenta también verás su historial en tu perfil.');
                return;
            }

            const btn = document.getElementById('btnPedido');
            btn.disabled = true;
            btn.textContent = 'Enviando pedido…';

            const res = await crearPedido(usuario.id, items.map(i => ({ id_producto: i.id_producto, cantidad: i.cantidad })));

            btn.disabled = false;
            btn.textContent = 'Hacer pedido';

            if (!res.success) {
                avisar(res.error, 'error');
                await cargarProductos();
                return;
            }

            Carrito.vaciar();
            avisar(`Pedido #${res.data.id_pedido} creado por ${dinero(res.data.total)}.`);
            await cargarProductos();
        }

        /* ---------- Arranque ---------- */

        document.addEventListener('DOMContentLoaded', async () => {
            inicializarNavbar('tienda');
            await cargarProductos();

            document.getElementById('filtrosTienda').addEventListener('click', (e) => {
                const chip = e.target.closest('[data-cat]');
                if (!chip) return;
                categoriaActiva = chip.dataset.cat;
                pintarFiltros();
                pintarProductos();
            });

            document.getElementById('contenedor-productos').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-agregar]');
                if (btn) agregar(btn.dataset.agregar);
            });

            document.getElementById('carritoItems').addEventListener('click', (e) => {
                const mas = e.target.closest('[data-mas]');
                const menos = e.target.closest('[data-menos]');
                const quitarBtn = e.target.closest('[data-quitar]');
                if (mas) cambiarCantidad(mas.dataset.mas, 1);
                if (menos) cambiarCantidad(menos.dataset.menos, -1);
                if (quitarBtn) quitar(quitarBtn.dataset.quitar);
            });

            document.getElementById('btnPedido').addEventListener('click', hacerPedido);
        });
    </script>
</body>
</html>
