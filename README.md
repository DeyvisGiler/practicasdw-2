# Mi Portafolio Web - Deyvis Giler

## 📝 Descripción del Proyecto

Este es un sitio web personal que incluye:
- **Página principal** con información personal, biografía y hobbies
- **Formulario de contacto funcional** que guarda mensajes en base de datos
- **Panel administrativo privado** para ver los mensajes recibidos
- **Diseño responsivo** con Bootstrap 5

El proyecto fue desarrollado como actividad académica para aplicar conocimientos de HTML, CSS, PHP, MySQL y despliegue en hosting gratuito.

## 🛠️ Tecnologías Utilizadas

- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Backend:** PHP 7.4+
- **Base de Datos:** MySQL
- **Hosting:** InfinityFree (gratuito)
- **Herramientas:** XAMPP (desarrollo local), FileZilla (FTP)

## 📂 Estructura del Proyecto

proyecto_completo/
├── index.php # Página principal
├── contacto.php # Formulario de contacto
├── admin/
│ ├── login.php # Login del panel admin
│ ├── mensajes.php # Visualización de mensajes
│ └── logout.php # Cierre de sesión
├── config/
│ └── database.php # Configuración de BD
└── README.md # Este archivo


## 🔧 Instalación Local (para pruebas en XAMPP)

### Requisitos Previos
- XAMPP instalado (Apache + MySQL)
- Navegador web

### Pasos para Instalar Localmente

1. **Clonar o copiar el proyecto:**

2. **Iniciar XAMPP:**
- Activar Apache y MySQL desde el panel de control

3. **Crear la base de datos:**
- Abrir `http://localhost/phpmyadmin`
- Crear una base de datos llamada `portafolio_db`
- Ejecutar el siguiente SQL:

```sql
-- Tabla de mensajes
CREATE TABLE mensajes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL,
 mensaje TEXT NOT NULL,
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de usuarios (admin)
CREATE TABLE usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL
);

-- Insertar usuario admin (contraseña: Admin123)
INSERT INTO usuarios (username, password) 
VALUES ('admin', '$2y$10$jlX7GyyCmbhE2WZIAXFYu.Y1FK.EvS2pTWoD6Ccl96doyI.RcRdE.');

🌐 Enlace del Proyecto en Línea
🔗 Visitar sitio web: https://deyvis.infinityfreeapp.com

Nota: El sitio está desplegado en InfinityFree, un servicio de hosting gratuito.