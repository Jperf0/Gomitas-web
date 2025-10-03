<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gomitas Web - Tienda Online</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        
        .nav-links a:hover {
            opacity: 0.8;
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.3s;
            margin: 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .features {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin: 20px;
            text-align: center;
            display: none;
        }
        
        .user-info.show {
            display: block;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">🍬 Gomitas Web</a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#" onclick="showLogin()">Iniciar Sesión</a></li>
                <li><a href="registro.php">Registrarse</a></li>
            </ul>
        </div>
    </nav>

    <div id="userInfo" class="user-info">
        <span id="welcomeMessage"></span>
        <button onclick="logout()" class="logout-btn">Cerrar Sesión</button>
    </div>

    <section class="hero">
        <h1>Bienvenido a Gomitas Web</h1>
        <p>La mejor tienda online de gomitas y dulces artesanales</p>
        <a href="gestionar_productos.php" class="btn">Ver Productos</a>
        <a href="#features" class="btn btn-outline">Conocer Más</a>
    </section>

    <section class="features" id="features">
        <h2>¿Qué Ofrecemos?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🍭</div>
                <h3>Gestión de Productos</h3>
                <p>Sistema completo para gestionar tu inventario de dulces y gomitas con operaciones CRUD completas.</p>
                <a href="gestionar_productos.php" class="btn">Gestionar Productos</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Sistema de Usuarios</h3>
                <p>Registro e inicio de sesión seguro para administradores y empleados de la tienda.</p>
                <a href="login.php" class="btn">Iniciar Sesión</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>Búsqueda Avanzada</h3>
                <p>Encuentra productos específicos por nombre, descripción o rango de precios de manera rápida.</p>
                <a href="buscar_productos.php" class="btn">Buscar Productos</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Gomitas Web. Proyecto de desarrollo web Joshua Hernández Ruiz, Eliphelet Natanael Olvera Rodríguez, Rodrigo Mayorga Castelán.</p>
    </footer>

    <script>
        // Verificar si hay sesión activa al cargar la página
        window.addEventListener('DOMContentLoaded', checkSession);

        async function checkSession() {
            try {
                const response = await fetch('api/usuarios/sesion');
                const data = await response.json();
                
                if (response.ok && data.sesion_activa) {
                    showUserInfo(data.usuario);
                }
            } catch (error) {
                console.log('No hay sesión activa');
            }
        }

        function showUserInfo(usuario) {
            const userInfo = document.getElementById('userInfo');
            const welcomeMessage = document.getElementById('welcomeMessage');
            const navLinks = document.getElementById('navLinks');
            
            welcomeMessage.textContent = `¡Hola, ${usuario.nombre} ${usuario.apellido}!`;
            userInfo.classList.add('show');
            
            // Cambiar links de navegación
            navLinks.innerHTML = `
                <li><a href="gestionar_productos.php">Productos</a></li>
                <li><a href="dashboard.php">Panel</a></li>
            `;
        }

        function showLogin() {
            window.location.href = 'login.php';
        }

        async function logout() {
            try {
                const response = await fetch('api/usuarios/logout', {
                    method: 'POST'
                });
                
                if (response.ok) {
                    window.location.reload();
                }
            } catch (error) {
                console.error('Error al cerrar sesión:', error);
            }
        }
    </script>
</body>
</html>