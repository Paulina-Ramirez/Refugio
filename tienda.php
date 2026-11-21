<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Refugio</title>
    <style>
        /* Diseño básico para que se vea la grilla */
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 20px; }
        h1 { text-align: center; color: #333; }
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .card img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; background-color: #eee; }
        .card h3 { font-size: 18px; margin: 10px 0; color: #333; }
        .card .precio { font-size: 20px; color: #28a745; font-weight: bold; }
        .card .categoria { font-size: 12px; color: #888; text-transform: uppercase; }
        .btn-comprar { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        .btn-comprar:hover { background: #0056b3; }
    </style>
</head>
<body>

    <h1>Nuestros Productos</h1>
    
    <!-- ESTE ES EL CONTENEDOR VACÍO DONDE SE INYECTARÁN LOS PRODUCTOS -->
    <div id="contenedor-productos" class="grid-productos">
        <p>Cargando productos...</p> <!-- Mensaje temporal -->
    </div>

    <!-- Conectamos tu lógica -->
    <script src="assets/js/api.js"></script>
    
    <script>
        // Este script lo harás tú (o se lo dejas a tu compañera) para que pinte las tarjetas
        document.addEventListener('DOMContentLoaded', async () => {
            const contenedor = document.getElementById('contenedor-productos');
            
            // Llamamos a tu función de api.js
            const productos = await obtenerProductos();

            // Limpiamos el mensaje de "Cargando..."
            contenedor.innerHTML = '';

            if (productos.length === 0) {
                contenedor.innerHTML = '<p>No hay productos disponibles por el momento.</p>';
                return;
            }

            // Recorremos los productos y creamos el HTML de cada tarjeta
            productos.forEach(prod => {
                const card = document.createElement('div');
                card.className = 'card';
                card.innerHTML = `
                    <img src="${prod.imagen_url}" alt="${prod.nombre}">
                    <span class="categoria">${prod.categoria}</span>
                    <h3>${prod.nombre}</h3>
                    <p class="precio">$${prod.precio}</p>
                    <p style="font-size:12px; color:#666;">Stock: ${prod.stock} uds.</p>
                    <button class="btn-comprar" onclick="alert('Aquí irá el carrito luego')">Añadir al carrito</button>
                `;
                contenedor.appendChild(card);
            });
        });
    </script>
</body>
</html>