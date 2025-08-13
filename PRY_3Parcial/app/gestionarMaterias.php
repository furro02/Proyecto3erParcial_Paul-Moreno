<?php 
require_once '../conexion/db.php';

$sql = "SELECT m.id, ma.nombre as Docente, m.nombre, m.nrc FROM materias m
        JOIN maestros ma ON m.maestro_id = ma.id
        ORDER BY m.id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM maestros";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$maestros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTA DE MATERIAS</title>
    <link href="../public/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@magicbruno/swalstrap5@1.0.8/dist/js/swalstrap5_all.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <style>
        :root {
            --bs-primary-rgb: 79, 70, 229;
            --bs-border-radius: 12px;
        }
        
        body {
            background-color: #f8fafc;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .table-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 2rem;
            margin-top: 1.5rem;
        }
        
        .page-header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        
        .btn-action {
            min-width: 100px;
        }
        
        .form-icon {
            width: 20px;
            height: 20px;
            margin-right: 0.5rem;
        }
        
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            background-color: #f8fafc;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(99, 102, 241, 0.05);
        }
        
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            letter-spacing: 0.05em;
        }
        
        .modal-header {
            border-bottom: none;
            padding: 1.5rem;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .form-floating>label {
            color: #64748b;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .btn-primary {
            background-color: #6366f1;
            border-color: #6366f1;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        
        .btn-outline-secondary {
            border-color: #e2e8f0;
            color: #64748b;
            font-weight: 500;
        }
        
        .btn-outline-secondary:hover {
            background-color: #f1f5f9;
            border-color: #e2e8f0;
            color: #475569;
        }
        
        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            font-weight: 500;
        }
        
        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container py-5">
        <div class="table-container">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="../index.php" class="btn btn-outline-secondary btn-lg d-inline-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="form-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver
                    </a>
                    <div class="text-end">
                        <h1 class="h2 fw-bold text-primary mb-1 d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                            </svg>
                            Lista de Materias
                        </h1>
                        <p class="text-muted mb-0">Gestión completa de materias registradas</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabla-Materias">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">ID</th>
                            <th class="py-3">Docente</th>
                            <th class="py-3">Nombre</th>
                            <th class="py-3">NRC</th>
                            <th class="text-center pe-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($materias as $user): ?>
                            <tr id="fila-<?php echo $user['id']; ?>">
                                <td class="ps-4 fw-semibold"><?php echo $user['id']; ?></td>
                                <td><?php echo $user['Docente']; ?></td>
                                <td><?php echo $user['nombre']; ?></td>
                                <td><?php echo $user['nrc']; ?></td>
                                <td class="text-center pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm btn-action btn-editar-usuario d-inline-flex align-items-center"
                                            data-id="<?php echo $user['id']; ?>"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Editar
                                        </button>
                                        
                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm btn-action btn-eliminar-usuario d-inline-flex align-items-center"
                                            data-id="<?php echo $user['id']; ?>"
                                            data-nombre="<?php echo $user['nombre']; ?>"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title d-flex align-items-center" id="modalEditarUsuarioLabel">
                        <svg xmlns="http://www.w3.org/2000/svg" class="me-2" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Editar Materia
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="id">
                    
                    <div class="row g-3">
                        <!-- Selector de Maestro -->
                        <div class="col-md-6">
                            <label for="maestro" class="form-label fw-semibold text-muted mb-2 d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Docente asignado
                            </label>
                            <select id="maestro" class="form-select">
                                <?php foreach ($maestros as $user): ?>
                                    <option value="<?php echo $user['id']; ?>"><?php echo $user['nombre']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Nombre de Materia -->
                        <div class="col-md-6">
                            <label for="nombre" class="form-label fw-semibold text-muted mb-2 d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                Nombre de la materia
                            </label>
                            <input type="text" class="form-control" id="nombre" placeholder="Ej: Matemáticas Avanzadas">
                        </div>
                        
                        <!-- Código NRC -->
                        <div class="col-md-6">
                            <label for="nrc" class="form-label fw-semibold text-muted mb-2 d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                                Código NRC
                            </label>
                            <input type="text" class="form-control" id="nrc" placeholder="Ej: A2578">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-4 border-top-0 d-flex justify-content-end">
                    <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center" data-bs-dismiss="modal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-primary d-inline-flex align-items-center" id="btn-actualizar-usuario">
                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Guardar cambios
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="../public/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
    const modalEditarUsuario = new bootstrap.Modal(
        document.getElementById('modalEditarUsuario'), {
            keyboard: false
        }
    )
    
    var tablaUsuarios = document.getElementById('tabla-Materias');
    tablaUsuarios.addEventListener('click', function(event) {
        if(event.target.classList.contains('btn-editar-usuario')) {
           var id = event.target.dataset.id;

            fetch('buscarMateriaPorId.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            }).then(function(response) {
                return response.json();
            }).then(function(request) {
                modalEditarUsuario.show();
                document.getElementById('id').value = request.id;
                document.getElementById('maestro').value = request.maestro_id;
                document.getElementById('nombre').value = request.nombre;
                document.getElementById('nrc').value = request.nrc;
                
                Toastify({
                    text: `Cargando datos de la materia ${request.nombre}`,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            }).catch(error => {
                Toastify({
                    text: "Error al cargar datos de la materia",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            })
        }

        if(event.target.classList.contains('btn-eliminar-usuario')) {
            var id = event.target.dataset.id;
            var nombre = event.target.dataset.nombre;

            Swal.fire({
                title: '¿Está seguro de eliminar esta materia?',
                text: nombre,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar!',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('eliminarMateria.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: id })
                    }).then(function(response) {
                        return response.json();
                    }).then(function(request) {
                        var fila = document.getElementById('fila-' + id);
                        fila.remove();
                        
                        Toastify({
                            text: `Materia ${nombre} eliminada correctamente`,
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                    }).catch(error => {
                        Toastify({
                            text: `Error al eliminar la materia ${nombre}`,
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                        }).showToast();
                    })
                }
            });
        }
    });

    var btnActualizarUsuario = document.getElementById('btn-actualizar-usuario');
    btnActualizarUsuario.addEventListener('click', function() {
       
        let id = document.getElementById('id').value;
        let maestro_id = document.getElementById('maestro').value;
        let nombre = document.getElementById('nombre').value;
        let nrc = document.getElementById('nrc').value;

        fetch('actualizarMateria.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(
                { 
                    id: id,
                    maestro_id: maestro_id,
                    nombre: nombre,
                    nrc: nrc
                }
            )
        }).then(function(response) {
            return response.json();
        }).then(function(request) {
            modalEditarUsuario.hide();
            
            Toastify({
                text: `Materia ${nombre} actualizada correctamente`,
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
            
            setTimeout(() => {
                location.reload();
            }, 1500);
        }).catch(error => {
            Toastify({
                text: `Error al actualizar la materia ${nombre}`,
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        })
    });
</script>
</body>
</html>