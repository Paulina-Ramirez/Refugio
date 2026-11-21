<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopciones - Refugio</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 20px; }
        h1 { text-align: center; color: #333; }
        .grid-mascotas { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; border-top: 5px solid #ff9800; }
        .card img { width: 100%; height: 200px; object-fit: cover; border-radius: 5px; background-color: #eee; }
        .card h3 { font-size: 18px; margin: 10px 0; color: #333; }
        .card .info { font-size: 14px; color: #666; margin-bottom: 10px; }
        .btn-adoptar { background: #ff9800; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        .btn-adoptar:hover { background: #e68a00; }
    </style>
</head>
<body>

    <h1>Mascotas en Adopción</h1>
    
    <!-- CONTENEDOR VACÍO -->
    <div id="contenedor-mascotas" class="grid-mascotas">
        <p>Buscando mascotas...</p>
    </div>

    <script src="assets/js/api.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const contenedor = document.getElementById('contenedor-mascotas');
            const mascotas = await obtenerMascotas();

            contenedor.innerHTML = '';

            if (mascotas.length === 0) {
                contenedor.innerHTML = '<p>No hay mascotas disponibles en este momento.</p>';
                return;
            }

            mascotas.forEach(mascota => {
                const card = document.createElement('div');
                card.className = 'card';
                card.innerHTML = `
                    <img src="${mascota.imagen_url}" alt="${mascota.nombre}">
                    <h3>${mascota.nombre}</h3>
                    <div class="info">
                        <strong>${mascota.especie}</strong> - ${mascota.raza}<br>
                        ${mascota.edad} | ${mascota.sexo}
                    </div>
                    <p style="font-size:13px;">${mascota.descripcion}</p>
                    <button class="btn-adoptar" onclick="alert('Aquí irá el formulario de adopción')">Quiero Adoptar</button>
                `;
                contenedor.appendChild(card);
            });
        });
    </script>
</body>
</html>