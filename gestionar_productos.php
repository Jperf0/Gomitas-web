<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Productos</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: auto; padding: 20px; }
        h1, h2 { text-align: center; }
        form { display: flex; flex-direction: column; gap: 10px; border: 1px solid #ccc; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
        input, textarea, button { padding: 10px; font-size: 1rem; }
        button { cursor: pointer; background-color: #007bff; color: white; border: none; }
        #btnCancelar { background-color: #6c757d; }
        #respuesta { margin-top: 20px; padding: 10px; border-radius: 5px; text-align: center;}
        .exito { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .acciones button { padding: 5px 10px; margin-right: 5px; font-size: 0.9rem; }
        .btn-editar { background-color: #ffc107; }
        .btn-eliminar { background-color: #dc3545; }
    </style>
</head>
<body>

    <h1>Gestión de Productos</h1>

    <form id="formularioProducto">
        <input type="hidden" id="id_producto"> <input type="text" id="nombre" placeholder="Nombre del Producto" required>
        <textarea id="descripcion" placeholder="Descripción del Producto"></textarea>
        <input type="number" id="precio" placeholder="Precio" step="0.01" required>
        <input type="number" id="proveedor" placeholder="ID del Proveedor" required>
        <button type="submit" id="btnGuardar">Guardar Producto</button>
        <button type="button" id="btnCancelar" style="display:none;">Cancelar Edición</button>
    </form>
    <div id="respuesta"></div>

    <h2>Listado de Productos</h2>
    <table id="tablaProductos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            </tbody>
    </table>

    <script>
        const apiUrl = 'api/productos';
        const formulario = document.getElementById('formularioProducto');
        const tablaBody = document.querySelector('#tablaProductos tbody');
        const respuestaDiv = document.getElementById('respuesta');
        const btnGuardar = document.getElementById('btnGuardar');
        const btnCancelar = document.getElementById('btnCancelar');

        // FUNCIÓN PARA CARGAR Y MOSTRAR TODOS LOS PRODUCTOS
        async function cargarProductos() {
            try {
                const response = await fetch(apiUrl);
                const productos = await response.json();
                tablaBody.innerHTML = ''; // Limpiar la tabla antes de llenarla

                if (productos.data && productos.data.length > 0) {
                    productos.data.forEach(producto => {
                        const fila = `
                            <tr>
                                <td>${producto.id_producto}</td>
                                <td>${producto.nombre_producto}</td>
                                <td>${producto.descripcion}</td>
                                <td>${producto.precio}</td>
                                <td class="acciones">
                                    <button class="btn-editar" onclick='editarProducto(${JSON.stringify(producto)})'>Editar</button>
                                    <button class="btn-eliminar" onclick='eliminarProducto(${producto.id_producto})'>Eliminar</button>
                                </td>
                            </tr>
                        `;
                        tablaBody.innerHTML += fila;
                    });
                } else {
                    tablaBody.innerHTML = '<tr><td colspan="5">No hay productos para mostrar.</td></tr>';
                }
            } catch (error) {
                console.error('Error al cargar productos:', error);
            }
        }

        // FUNCIÓN PARA MANEJAR EL ENVÍO DEL FORMULARIO (CREAR Y ACTUALIZAR)
        formulario.addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = document.getElementById('id_producto').value;
            const datosProducto = {
                nombre_producto: document.getElementById('nombre').value,
                descripcion: document.getElementById('descripcion').value,
                precio: document.getElementById('precio').value,
                id_proveedor: document.getElementById('proveedor').value
            };

            const esEdicion = id !== '';
            const url = esEdicion ? `${apiUrl}/${id}` : apiUrl;
            const method = esEdicion ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(datosProducto)
                });
                const data = await response.json();
                mostrarRespuesta(data.message, true);
                resetearFormulario();
                cargarProductos();
            } catch (error) {
                mostrarRespuesta('Ocurrió un error.', false);
                console.error('Error:', error);
            }
        });

        // FUNCIÓN PARA PREPARAR EL FORMULARIO PARA EDICIÓN
        function editarProducto(producto) {
            document.getElementById('id_producto').value = producto.id_producto;
            document.getElementById('nombre').value = producto.nombre_producto;
            document.getElementById('descripcion').value = producto.descripcion;
            document.getElementById('precio').value = producto.precio;
            document.getElementById('proveedor').value = producto.id_proveedor;
            btnGuardar.textContent = 'Actualizar Producto';
            btnCancelar.style.display = 'block';
            window.scrollTo(0, 0); // Subir al inicio de la página
        }

        // FUNCIÓN PARA ELIMINAR UN PRODUCTO
        async function eliminarProducto(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este producto?')) {
                try {
                    const response = await fetch(`${apiUrl}/${id}`, { method: 'DELETE' });
                    const data = await response.json();
                    mostrarRespuesta(data.message, true);
                    cargarProductos();
                } catch (error) {
                    mostrarRespuesta('Ocurrió un error.', false);
                    console.error('Error:', error);
                }
            }
        }
        
        // FUNCIÓN PARA RESETEAR EL FORMULARIO
        function resetearFormulario() {
            formulario.reset();
            document.getElementById('id_producto').value = '';
            btnGuardar.textContent = 'Guardar Producto';
            btnCancelar.style.display = 'none';
        }
        
        btnCancelar.addEventListener('click', resetearFormulario);

        // FUNCIÓN PARA MOSTRAR MENSAJES DE RESPUESTA
        function mostrarRespuesta(mensaje, esExito) {
            respuestaDiv.textContent = mensaje;
            respuestaDiv.className = esExito ? 'exito' : 'error';
            setTimeout(() => respuestaDiv.textContent = '', 3000); // Ocultar mensaje después de 3 seg
        }

        // Carga inicial de productos cuando la página está lista
        document.addEventListener('DOMContentLoaded', cargarProductos);
    </script>
</body>
</html>