<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gomitas Web</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            line-height: 1.6;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 0;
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
            align-items: center;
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
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid white;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .welcome-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .welcome-section h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome-section p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .dashboard-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }
        
        .card-description {
            color: #666;
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .stats-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 500;
        }
        
        .user-info {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">🍬 Gomitas Web</a>
            <ul class="nav-links">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="gestionar_productos.php">Productos</a></li>
                <li><a href="buscar_productos.php">Buscar</a></li>
                <li><button onclick="logout()" class="logout-btn">Cerrar Sesión</button></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div id="userInfo" class="user-info" style="display: none;">
            <span id="welcomeMessage"></span>
        </div>

        <div class="welcome-section">
            <h1>Panel de Control</h1>
            <p>Gestiona tu tienda de gomitas desde aquí</p>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">🍭</div>
                <h3 class="card-title">Gestionar Productos</h3>
                <p class="card-description">Añade, edita o elimina productos de tu inventario</p>
                <a href="gestionar_productos.php" class="btn">Ir a Productos</a>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">🔍</div>
                <h3 class="card-title">Buscar Productos</h3>
                <p class="card-description">Encuentra productos específicos por nombre o precio</p>
                <a href="buscar_productos.php" class="btn">Buscar</a>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">👥</div>
                <h3 class="card-title">Gestión de Usuarios</h3>
                <p class="card-description">Administra las cuentas de usuario del sistema</p>
                <a href="registro.php" class="btn">Registrar Usuario</a>
            </div>
        </div>

        <div class="stats-section">
            <h2 style="margin-bottom: 20px; text-align: center; color: #333;">📊 Estadísticas</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" id="totalProducts">-</div>
                    <div class="stat-label">Total Productos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="avgPrice">-</div>
                    <div class="stat-label">Precio Promedio</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="totalUsers">-</div>
                    <div class="stat-label">Usuarios Registrados</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="lastUpdate">-</div>
                    <div class="stat-label">Última Actualización</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Verificar sesión al cargar la página
        window.addEventListener('DOMContentLoaded', () => {
            checkSession();
            loadStats();
        });

        async function checkSession() {
            try {
                const response = await fetch('api/usuarios/sesion');
                const data = await response.json();
                
                if (response.ok && data.sesion_activa) {
                    showUserInfo(data.usuario);
                } else {
                    // Si no hay sesión, redirigir al login
                    window.location.href = 'login.php';
                }
            } catch (error) {
                console.error('Error al verificar sesión:', error);
                window.location.href = 'login.php';
            }
        }

        function showUserInfo(usuario) {
            const userInfo = document.getElementById('userInfo');
            const welcomeMessage = document.getElementById('welcomeMessage');
            
            welcomeMessage.innerHTML = `
                <strong>Bienvenido, ${usuario.nombre} ${usuario.apellido}</strong><br>
                <small>Email: ${usuario.email}</small>
            `;
            userInfo.style.display = 'block';
        }

        async function loadStats() {
            try {
                // Cargar estadísticas de productos
                const response = await fetch('api/productos');
                const data = await response.json();
                
                if (data.data) {
                    const products = data.data;
                    document.getElementById('totalProducts').textContent = products.length;
                    
                    // Calcular precio promedio
                    const avgPrice = products.reduce((sum, product) => sum + parseFloat(product.precio), 0) / products.length;
                    document.getElementById('avgPrice').textContent = `$${avgPrice.toFixed(2)}`;
                }
                
                // Simulación de otros stats (en un proyecto real, vendrían de la API)
                document.getElementById('totalUsers').textContent = '1+';
                document.getElementById('lastUpdate').textContent = new Date().toLocaleDateString();
                
            } catch (error) {
                console.error('Error al cargar estadísticas:', error);
            }
        }

        async function logout() {
            try {
                const response = await fetch('api/usuarios/logout', {
                    method: 'POST'
                });
                
                if (response.ok) {
                    window.location.href = 'index.php';
                }
            } catch (error) {
                console.error('Error al cerrar sesión:', error);
            }
        }
    </script>
</body>
</html>