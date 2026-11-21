// assets/js/api.js

// Definimos la URL base de nuestra API (Asegúrate de que el puerto sea el correcto)
const API_URL = 'http://localhost:8080/Refugio/api';

/**
 * Función para iniciar sesión
 * @param {string} email - Correo del usuario
 * @param {string} password - Contraseña del usuario
 * @returns {Promise<Object>} Objeto con éxito o error
 */
async function iniciarSesion(email, password) {
    try {
        const response = await fetch(`${API_URL}/auth.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email: email, password: password })
        });

        const data = await response.json();

        if (response.ok) {
            // Login exitoso: Guardamos los datos en Session Storage
            sessionStorage.setItem('usuario', JSON.stringify(data.usuario));
            console.log("Login exitoso. Redirigiendo...");
            
            // Redirigir según el rol
            if (data.usuario.rol === 'Admin') {
                window.location.href = 'admin.php'; // Ajustado para la raíz
            } else {
                window.location.href = 'index.php'; // Ajustado para la raíz
            }
            return { success: true, data: data };
        } else {
            // Error del servidor (contraseña mal, etc)
            return { success: false, error: data.error };
        }
    } catch (error) {
        console.error("Error de red o servidor apagado:", error);
        return { success: false, error: "Error de conexión. Revisa si XAMPP está encendido." };
    }
}

/**
 * Función para cerrar sesión
 */
function cerrarSesion() {
    sessionStorage.removeItem('usuario');
    window.location.href = 'login.php';
}

// Función auxiliar para saber si hay un usuario logueado
function obtenerUsuarioLogueado() {
    const usuario = sessionStorage.getItem('usuario');
    return usuario ? JSON.parse(usuario) : null;
}

//Función para registrar un nuevo usuario
async function registrarUsuario(nombre, email, password) {
    try {
        const response = await fetch(`${API_URL}/registro.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nombre, email, password })
        });
        const data = await response.json();
        
        if (response.ok) {
            return { success: true, mensaje: data.mensaje };
        } else {
            return { success: false, error: data.error };
        }
    } catch (error) {
        return { success: false, error: "Error de conexión." };
    }
}

//Función para traer los productos de la tienda
async function obtenerProductos() {
    try {
        const response = await fetch(`${API_URL}/productos.php`);
        if (response.ok) {
            const productos = await response.json();
            return productos; // Devuelve el array de productos
        }
    } catch (error) {
        console.error("Error al cargar productos:", error);
        return [];
    }
}

//Función para traer las mascotas en adopción
async function obtenerMascotas() {
    try {
        const response = await fetch(`${API_URL}/mascotas.php`);
        if (response.ok) {
            const mascotas = await response.json();
            return mascotas; // Devuelve el array de mascotas
        }
    } catch (error) {
        console.error("Error al cargar mascotas:", error);
        return [];
    }
}

//Envía una solicitud de adopción
async function solicitarAdopcion(idUsuario, idMascota, motivo) {
    try {
        const response = await fetch(`${API_URL}/solicitar_adopcion.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_usuario: idUsuario, id_mascota: idMascota, motivo: motivo })
        });
        const data = await response.json();
        return response.ok ? { success: true, mensaje: data.mensaje } : { success: false, error: data.error };
    } catch (error) {
        return { success: false, error: "Error de conexión." };
    }
}

// Obtiene todas las solicitudes (Para el panel de Admin)
async function obtenerSolicitudesAdmin() {
    try {
        const response = await fetch(`${API_URL}/admin_solicitudes.php`);
        if (response.ok) return await response.json();
    } catch (error) {
        console.error("Error al cargar solicitudes:", error);
        return [];
    }
}

//Aprueba o Rechaza una solicitud (Para el panel de Admin)
async function resolverSolicitud(idSolicitud, nuevoEstado, idMascota) {
    try {
        const response = await fetch(`${API_URL}/admin_resolver_solicitud.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_solicitud: idSolicitud, nuevo_estado: nuevoEstado, id_mascota: idMascota })
        });
        const data = await response.json();
        return response.ok ? { success: true, mensaje: data.mensaje } : { success: false, error: data.error };
    } catch (error) {
        return { success: false, error: "Error de conexión." };
    }
}

/**
 * Envía el carrito al servidor para crear el pedido
 * @param {number} idUsuario 
 * @param {Array} carrito - Ej: [{id_producto: 1, cantidad: 2}]
 */
async function crearPedido(idUsuario, carrito) {
    try {
        const response = await fetch(`${API_URL}/crear_pedido.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_usuario: idUsuario, carrito: carrito })
        });
        const data = await response.json();
        return response.ok ? { success: true, data: data } : { success: false, error: data.error };
    } catch (error) {
        return { success: false, error: "Error de conexión." };
    }
}

//Agrega un nuevo producto (Para el panel de Admin)
async function agregarProducto(nombre, precio, stock, idCategoria, descripcion = '', imagenUrl = '') {
    try {
        const response = await fetch(`${API_URL}/admin_crear_producto.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                nombre: nombre, 
                precio: precio, 
                stock: stock, 
                id_categoria: idCategoria,
                descripcion: descripcion,
                imagen_url: imagenUrl
            })
        });
        const data = await response.json();
        return response.ok ? { success: true, mensaje: data.mensaje } : { success: false, error: data.error };
    } catch (error) {
        return { success: false, error: "Error de conexión." };
    }
}