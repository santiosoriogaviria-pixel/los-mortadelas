<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <title>Reto 10 Softparty</title>

  
    
    <style>
        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #000000ff;
            color: #333;
            line-height: 1.6;
        }

        /* Contenedor principal del formulario */
        .content-form {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 50px 20px;
            max-width: 1200px;
            margin: 0 auto;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 50px;
        }

        @media (max-width: 768px) {
            .content-form {
                flex-direction: column;
                padding: 30px 15px;
            }
        }

        /* Columnas para formulario e imagen */
        .column {
            flex: 1;
            padding: 0 20px;
        }

        .formulario {
            text-align: left;
        }

        .apartado {
            text-align: center;
        }

        .apartado img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
        }

        /* Título del formulario */
        h1 {
            color: #00ffd9ff;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-align: center;
        }

        /* Campos del formulario */
        .campo-form {
            margin-bottom: 20px;
        }

        .campo-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .campo-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .campo-form input:focus {
            outline: none;
            border-color: #00f0e4ff;
            box-shadow: 0 0 5px rgba(15, 227, 220, 0.82);
        }

        /* Botón de enviar */
        .btn-enviar {
            width: 100%;
            padding: 12px;
            background-color: #00f0e4;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-enviar:hover {
            background-color:  #00f0e4;
        }

        /* Sección de tabla de resultados */
        .tabla-resultados {
            max-width: 1200px;
            margin: 0 auto 50px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .tabla-resultados h2 {
            color: #00f0e4;
            margin-bottom: 20px;
        }

        /* Botones de la tabla */
        .text-center .btn {
            margin: 0 5px;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn-info {
            background-color: #00f0e4;
            border-color: #00f0e4;
        }

        .btn-info:hover {
            background-color: #00f0e4;
            border-color: #00f0e4;
        }

        .btn-danger {
            background-color: #b00ddeff;
            border-color: #b00ddeff;
        }

        .btn-danger:hover {
            background-color: #b00ddeff;
            border-color: #b00ddeff;
        }

        .ml-2 {
            margin-left: 0.5rem;
        }

        /* Estilos de la tabla */
        .table {
            margin-top: 20px;
            background-color: #fff;
        }

        .table th {
            background-color: #00f0e4;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }

        /* Mensaje de no registros */
        .text-muted {
            color: #6c757d !important;
            font-style: italic;
        }

        /* Responsive para móviles */
        @media (max-width: 768px) {
            .content-form {
                margin-bottom: 20px;
            }
            
            .tabla-resultados {
                padding: 15px;
                margin-bottom: 20px;
            }
            
            .table {
                font-size: 14px;
            }
            
            .table th,
            .table td {
                padding: 8px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            h2 {
                font-size: 1.5em;
            }
        }

        /* Animaciones suaves */
        .content-form,
        .tabla-resultados {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="content-form">
        <div class="formulario column">
            <h1>Formulario de Registro</h1>
            <form action="#" method="post" id="registroForm">
                <div class="campo-form">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
                </div>
                <div class="campo-form">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" placeholder="Apellido" required>
                </div>
                <div class="campo-form">
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="email" name="email" placeholder="Correo Electrónico" required>
                </div>
                <button class="btn-enviar" type="submit">Enviar</button>
            </form>
        </div>
        <div class="apartado column">
            <img src="assets/images/desarrollador.svg" alt="Desarrollador" srcset="">
        </div>
    </div>

    <div class="tabla-resultados">
        <h2 class="text-center">Usuarios registrados</h2>
        
        <div class="text-center mb-3">
            <button id="btnVerTodos" class="btn btn-info">👁 Ver todos los registros</button>
            <button id="btnEliminarTodos" class="btn btn-danger ml-2">🗑 Eliminar todos</button>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Correo Electrónico</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-body">
                <tr>
                    <td colspan="4" class="text-muted text-center">Aún no hay registros</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function agregarRegistro(nombre, apellido, email) {
            const id = Date.now();
            const tbody = document.getElementById('tabla-body');
            
            if (tbody.children[0].textContent.includes('Aún no hay registros')) {
                tbody.innerHTML = '';
            }
            
            const fila = document.createElement('tr');
            fila.innerHTML = `
                <td>${nombre}</td>
                <td>${apellido}</td>
                <td>${email}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="eliminarRegistro(${id})">
                        🗑 Eliminar
                    </button>
                </td>
            `;
            tbody.appendChild(fila);
            
            let registros = JSON.parse(localStorage.getItem('registros')) || [];
            registros.push({ id, nombre, apellido, email });
            localStorage.setItem('registros', JSON.stringify(registros));
            
            Swal.fire('¡Registro agregado!', 'El usuario ha sido registrado correctamente.', 'success');
        }

        function eliminarRegistro(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Deseas eliminar este registro?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#22ff00ff',
                cancelButtonColor: 'rgba(255, 0, 0, 1)',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const filas = document.querySelectorAll('#tabla-body tr');
                    filas.forEach((fila, index) => {
                        const btn = fila.querySelector('button');
                        if (btn && btn.onclick.toString().includes(id)) {
                            fila.remove();
                        }
                    });
                    
                    let registros = JSON.parse(localStorage.getItem('registros')) || [];
                    registros = registros.filter(reg => reg.id !== id);
                    localStorage.setItem('registros', JSON.stringify(registros));
                    
                    if (document.querySelectorAll('#tabla-body tr').length === 0) {
                        document.getElementById('tabla-body').innerHTML = 
                            '<tr><td colspan="4" class="text-muted text-center">Aún no hay registros</td></tr>';
                    }
                    
                    Swal.fire('¡Eliminado!', 'El registro ha sido eliminado.', 'success');
                }
            });
        }

        document.getElementById('registroForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido').value;
            const email = document.getElementById('email').value;
            
            if (nombre && apellido && email) {
                agregarRegistro(nombre, apellido, email);
                this.reset();
            } else {
                Swal.fire('Error', 'Por favor, completa todos los campos.', 'error');
            }
        });

        window.addEventListener('load', function() {
            const registros = JSON.parse(localStorage.getItem('registros')) || [];
            registros.forEach(reg => {
                agregarRegistro(reg.nombre, reg.apellido, reg.email);
            });
        });

        document.getElementById('btnVerTodos').addEventListener('click', function() {
            Swal.fire('Info', 'Todos los registros ya están visibles en la tabla.', 'info');
        });

        document.getElementById('btnEliminarTodos').addEventListener('click', function() {
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Deseas eliminar todos los registros?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar todos',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('registros');
                    document.getElementById('tabla-body').innerHTML = 
                        '<tr><td colspan="4" class="text-muted text-center">Aún no hay registros</td></tr>';
                    Swal.fire('¡Eliminados!', 'Todos los registros han sido eliminados.', 'success');
                }
            });
        });
    </script>
</body>
</html>