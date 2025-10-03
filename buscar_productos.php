<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Productos - Gomitas Web</title>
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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        label {
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        input {
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-clear {
            background: #6c757d;
            margin-left: 10px;
        }
        
        .results-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .results-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e1e1e1;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        
        .product-card {
            background: white;
            border: 1px solid #e1e1e1;
            border-radius: 10px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .product-description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .product-provider {
            font-size: 0.9rem;
            color: #888;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-results .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .search-form {
                grid-template-columns: 1fr;
            }
            
            .products-grid {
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
                <li><a href="gestionar_productos.php">Gestionar</a></li>
                <li><a href="buscar_productos.php">Buscar</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="search-section">
            <h1 style="margin-bottom: 20px; color: #333;">🔍 Buscar Productos</h1>
            
            <form class="search-form" id="searchForm">
                <div class="form-group">
                    <label for="searchTerm">Buscar por nombre o descripción:</label>
                    <input type="text" id="searchTerm" placeholder="Ej: gomitas, ositos, dulces...">
                </div>
                
                <div class="form-group">
                    <label for="minPrice">Precio mínimo:</label>
                    <input type="number" id="minPrice" step="0.01" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label for="maxPrice">Precio máximo:</label>
                    <input type="number" id="maxPrice" step="0.01" placeholder="100.00">
                </div>
                
                <div style="display: flex;">
                    <button type="submit" class="btn">Buscar</button>
                    <button type="button" class="btn btn-clear" onclick="clearSearch()">Limpiar</button>
                </div>
            </form>
        </div>

        <div class="results-section">
            <div class="results-header">
                <h2 id="resultsTitle">Todos los Productos</h2>
                <p id="resultsCount">Cargando productos...</p>
            </div>
            
            <div id="resultsContainer">
                <div class="products-grid" id="productsGrid">
                    <!-- Los productos se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <script>
        const searchForm = document.getElementById('searchForm');
        const productsGrid = document.getElementById('productsGrid');
        const resultsTitle = document.getElementById('resultsTitle');
        const resultsCount = document.getElementById('resultsCount');

        // Cargar todos los productos al inicio
        window.addEventListener('DOMContentLoaded', () => {
            loadProducts();
        });

        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            performSearch();
        });

        async function loadProducts(searchParams = '') {
            try {
                const url = searchParams ? `api/productos?${searchParams}` : 'api/productos';
                const response = await fetch(url);
                const data = await response.json();
                
                displayProducts(data);
            } catch (error) {
                console.error('Error al cargar productos:', error);
                showNoResults('Error al cargar productos');
            }
        }

        function performSearch() {
            const searchTerm = document.getElementById('searchTerm').value.trim();
            const minPrice = document.getElementById('minPrice').value;
            const maxPrice = document.getElementById('maxPrice').value;
            
            const params = new URLSearchParams();
            if (searchTerm) params.append('q', searchTerm);
            if (minPrice) params.append('precio_min', minPrice);
            if (maxPrice) params.append('precio_max', maxPrice);
            
            const searchParams = params.toString();
            
            if (searchParams) {
                resultsTitle.textContent = 'Resultados de Búsqueda';
                loadProducts(searchParams);
            } else {
                resultsTitle.textContent = 'Todos los Productos';
                loadProducts();
            }
        }

        function displayProducts(data) {
            if (data.data && data.data.length > 0) {
                resultsCount.textContent = `${data.data.length} producto(s) encontrado(s)`;
                
                const productsHTML = data.data.map(producto => `
                    <div class="product-card">
                        <div class="product-name">${producto.nombre_producto}</div>
                        <div class="product-description">${producto.descripcion}</div>
                        <div class="product-price">$${parseFloat(producto.precio).toFixed(2)}</div>
                        <div class="product-provider">Proveedor ID: ${producto.id_proveedor}</div>
                    </div>
                `).join('');
                
                productsGrid.innerHTML = productsHTML;
            } else {
                showNoResults(data.message || 'No se encontraron productos');
            }
        }

        function showNoResults(message) {
            resultsCount.textContent = '0 productos encontrados';
            productsGrid.innerHTML = `
                <div class="no-results">
                    <div class="icon">🚫</div>
                    <h3>${message}</h3>
                    <p>Intenta con otros términos de búsqueda o verifica los filtros.</p>
                </div>
            `;
        }

        function clearSearch() {
            document.getElementById('searchTerm').value = '';
            document.getElementById('minPrice').value = '';
            document.getElementById('maxPrice').value = '';
            resultsTitle.textContent = 'Todos los Productos';
            loadProducts();
        }
    </script>
</body>
</html>