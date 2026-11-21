# Proyecto Refugio - Backend y Base de Datos

¡Bienvenida al repositorio del proyecto **Refugio**! Esta es una plataforma web diseñada para un refugio de animales que incluye un sistema de adopciones y una tienda en línea de productos (alimentos, juguetes, etc.).

> **Nota importante:** Este repositorio contiene el **Backend completo (PHP + MySQL)** y la lógica de conexión (JavaScript). La parte visual (Frontend/HTML/CSS) está siendo desarrollada por la compañera de equipo.

---

## Guía de Instalación (Para el equipo)

Sigue estos pasos para levantar el proyecto en tu computadora local usando XAMPP.

### 1. Requisitos previos
*   Tener instalado **XAMPP** (con Apache y MySQL).
*   Tener instalado **Git**.
*   Tener un editor de código (VS Code recomendado).

### 2. Clonar el repositorio
Abre tu terminal o consola, ve a la carpeta `htdocs` de tu XAMPP y clona el proyecto:
```bash
cd C:\xampp\htdocs
git clone https://github.com/Paulina-Ramirez/Refugio.git Refugio
```

### 3. Configurar la Base de Datos
Abre el Panel de Control de XAMPP e inicia los servicios de Apache y MySQL.

Ve a http://localhost/phpmyadmin/ (o usa la consola de MySQL).

Crea una base de datos llamada refugio.

Importa el archivo database.sql que se encuentra en la raíz de este proyecto. (Si no lo tienes, pídeselo a tu compañero de equipo).

Verifica que la conexión en api/config/database.php coincida con tu configuración local (usuario root, sin contraseña por defecto en XAMPP).

### 4. Levantar el proyecto
Si Apache te está corriendo en el puerto 8080, entra a:
http://localhost:8080/Refugio/index.php

(Si te corre en el puerto 80, solo quita el :8080).
