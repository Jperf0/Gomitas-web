# Gomitas Web - Proyecto de Desarrollo Web

## Descripción General
Aplicación web para la venta de productos (gomitas) desarrollada como proyecto académico para la materia de Desarrollo de Aplicaciones Web. El sistema implementa operaciones CRUD completas, autenticación de usuarios y una API RESTful.

## Tecnologías Utilizadas
- **Servidor Web**: Apache (XAMPP)
- **Lenguaje de Programación**: PHP
- **Base de Datos**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Herramientas**: phpMyAdmin, Git

## Estructura del Proyecto
```
/gomitas-web
├── api/                    # Backend de la aplicación
│   ├── index.php          # Archivo principal de la API
│   ├── config/            # Configuración de base de datos
│   │   └── basedatos.php
│   ├── controlers/        # Lógica de los endpoints API
│   │   ├── productocontroller.php
│   │   └── usuariocontroller.php
│   ├── models/            # Clases para interactuar con BD
│   │   ├── productos.php
│   │   └── usuario.php
│   ├── routes/            # Definición de rutas para endpoints
│   │   └── routes.php
│   └── .htaccess         # Configuración de URLs amigables
├── index.php             # Página principal
├── login.php             # Página de inicio de sesión
├── registro.php          # Página de registro
├── dashboard.php         # Panel de usuario
├── gestionar_productos.php  # CRUD de productos
└── buscar_productos.php  # Búsqueda de productos
```

## Funcionalidades Implementadas

### 1. Gestión de Usuarios
- ✅ Registro de nuevos usuarios
- ✅ Inicio de sesión con validación de credenciales
- ✅ Autenticación mediante sesiones PHP
- ✅ Cierre de sesión

### 2. Gestión de Productos
- ✅ Crear nuevos productos
- ✅ Listar todos los productos
- ✅ Actualizar productos existentes
- ✅ Eliminar productos
- ✅ Buscar productos por nombre
- ✅ Filtrar por rango de precios

### 3. API RESTful
- ✅ Endpoints para operaciones CRUD
- ✅ Respuestas en formato JSON
- ✅ Métodos HTTP apropiados (GET, POST, PUT, DELETE)

### 4. Formularios Web
- ✅ Formulario de registro de usuarios
- ✅ Formulario de inicio de sesión
- ✅ Formulario de gestión de productos
- ✅ Formulario de búsqueda

### 5. Base de Datos
- ✅ Diseño de tablas `usuario` y `producto`
- ✅ Consultas SQL para todas las operaciones
- ✅ Conexión segura mediante PDO

## Instalación y Configuración

### Prerrequisitos
- XAMPP instalado y funcionando
- Navegador web moderno

### Pasos de Instalación
1. Clonar o descargar el proyecto en la carpeta `htdocs` de XAMPP
2. Iniciar Apache y MySQL desde el panel de XAMPP
3. Crear la base de datos en phpMyAdmin:
   ```sql
   CREATE DATABASE gomitas;
   ```
4. Crear las tablas necesarias:
   ```sql
   USE gomitas;
   
   CREATE TABLE usuario (
       id_usuario INT AUTO_INCREMENT PRIMARY KEY,
       nombre VARCHAR(50) NOT NULL,
       apellido VARCHAR(50) NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL
   );
   
   CREATE TABLE producto (
       id_producto INT AUTO_INCREMENT PRIMARY KEY,
       nombre_producto VARCHAR(100) NOT NULL,
       descripcion TEXT,
       precio DECIMAL(10,2) NOT NULL,
       id_proveedor INT NOT NULL
   );
   ```
5. Acceder a `http://localhost/gomitas-web`

## Uso de la Aplicación

### Para Usuarios
1. Registrarse en el sistema desde `registro.php`
2. Iniciar sesión desde `login.php`
3. Acceder al dashboard para navegar por las funcionalidades
4. Gestionar productos desde el panel de administración

### API Endpoints
- `GET /api/productos` - Obtener todos los productos
- `POST /api/productos` - Crear nuevo producto
- `PUT /api/productos/{id}` - Actualizar producto
- `DELETE /api/productos/{id}` - Eliminar producto
- `GET /api/productos?q=termino` - Buscar productos
- `POST /api/usuarios/registro` - Registrar usuario
- `POST /api/usuarios/login` - Iniciar sesión
- `POST /api/usuarios/logout` - Cerrar sesión

## Características Técnicas

### Seguridad
- Sanitización de datos de entrada
- Prevención de inyección SQL mediante prepared statements
- Hasheo de contraseñas con `password_hash()`
- Validación de sesiones del lado del servidor

### Arquitectura
- Patrón MVC simplificado
- Separación de responsabilidades
- Código limpio y bien documentado
- Manejo de errores apropiado

## Autor
Proyecto desarrollado para la materia de Desarrollo de Aplicaciones Web - Instituto Politécnico Nacional, UPIIT Campus Tlaxcala.# Gomitas-web
