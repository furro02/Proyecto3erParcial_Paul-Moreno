<?php
require_once '../conexion/db.php';

// Query for grades
$query = "SELECT 
            notas.id,
            estudiantes.nombre AS estudiante_nombre, 
            materias.nombre AS materia_nombre, 
            notas.n1, 
            notas.n2, 
            notas.n3, 
            notas.promedio 
          FROM notas
          JOIN estudiantes ON notas.estudiante_id = estudiantes.id 
          JOIN materias ON notas.materia_id = materias.id
          ORDER BY notas.id";

$stmt = $pdo->prepare($query);
$stmt->execute();
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query for students
$sql = "SELECT * FROM estudiantes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query for subjects
$sql = "SELECT * FROM materias";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Notas</title>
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
        }
        
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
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
        
        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: white;
            font-weight: 500;
        }
        
        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container py-5">
        <div class="table-container">
            <div class="page-header">
                <div class="mb-4">
                    <a href="../index.php" class="btn btn-outline-secondary btn-lg d-inline-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="form-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver al inicio
                    </a>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h2 fw-bold text-primary mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi me-2" width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 19h14v2H5zM6 3v8a3 3 0 003 3h6a3 3 0 003-3V3h-2v8a1 1 0 01-1 1H9a1 1 0 01-1-1V3H6zm7-2h2v3h-2V1zM9 1h2v3H9V1zM5 7h14v2H5z" />
                            </svg>
                            Lista de Notas
                        </h1>
                        <p class="text-muted mb-0">Gestión completa de notas registradas en el sistema</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover align-middle" id="tabla-notas">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Estudiante</th>
                            <th>Materia</th>
                            <th class="text-center">Nota 1</th>
                            <th class="text-center">Nota 2</th>
                            <th class="text-center">Nota 3</th>
                            <th class="text-center">Promedio</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($notas as $nota): ?>
                        <tr>
                            <td class="ps-4 fw-medium"><?= htmlspecialchars($nota['estudiante_nombre']) ?></td>
                            <td><?= htmlspecialchars($nota['materia_nombre']) ?></td>
                            <td class="text-center"><?= number_format($nota['n1'], 2) ?></td>
                            <td class="text-center"><?= number_format($nota['n2'], 2) ?></td>
                            <td class="text-center"><?= number_format($nota['n3'], 2) ?></td>
                            <td class="text-center fw-bold"><?= number_format($nota['promedio'], 2) ?></td>
                            <td class="text-center">
                                <?php 
                                $estado = ($nota['promedio'] >= 14) ? 'APROBADO' : 'REPROBADO';
                                $badgeClass = ($nota['promedio'] >= 14) ? 'bg-success' : 'bg-danger';
                                ?>
                                <span class="badge <?= $badgeClass ?> rounded-pill"><?= $estado ?></span>
                            </td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-warning btn-editar-nota d-inline-flex align-items-center" data-id="<?= $nota['id'] ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Editar
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="modalEditarNota" tabindex="-1" aria-labelledby="modalEditarNotaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title d-flex align-items-center" id="modalEditarNotaLabel">
                                <svg xmlns="http://www.w3.org/2000/svg" class="me-2" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Editar Notas
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="form-editar-nota">
                                <input type="hidden" id="id">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="estudiante" class="form-label fw-semibold text-muted mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            Estudiante
                                        </label>
                                        <select name="estudiante_id" id="estudiante" class="form-select" required>
                                            <?php foreach ($estudiantes as $estudiante): ?>
                                                <option value="<?= $estudiante['id'] ?>">
                                                    <?= htmlspecialchars($estudiante['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="materia" class="form-label fw-semibold text-muted mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            Materia
                                        </label>
                                        <select name="materia_id" id="materia" class="form-select" required>
                                            <?php foreach ($materias as $materia): ?>
                                                <option value="<?= $materia['id'] ?>">
                                                    <?= htmlspecialchars($materia['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label for="nota1" class="form-label fw-semibold text-muted mb-2">Parcial 1</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control" id="nota1" name="nota_1" required min="0" max="20" placeholder="0.00">
                                            <span class="input-group-text bg-light">/ 20</span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <label for="nota2" class="form-label fw-semibold text-muted mb-2">Parcial 2</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control" id="nota2" name="nota_2" required min="0" max="20" placeholder="0.00">
                                            <span class="input-group-text bg-light">/ 20</span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <label for="nota3" class="form-label fw-semibold text-muted mb-2">Parcial 3</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control" id="nota3" name="nota_3" required min="0" max="20" placeholder="0.00">
                                            <span class="input-group-text bg-light">/ 20</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                                    <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center" data-bs-dismiss="modal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Guardar Cambios
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../public/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
    const modalEditarNota = new bootstrap.Modal(
        document.getElementById('modalEditarNota'), {
            keyboard: false,
            backdrop: 'static'
        }
    );
    
    document.getElementById('tabla-notas').addEventListener('click', function(event) {
        if(event.target.classList.contains('btn-editar-nota') || 
           event.target.closest('.btn-editar-nota')) {
            const button = event.target.classList.contains('btn-editar-nota') ? 
                event.target : event.target.closest('.btn-editar-nota');
            const id = button.dataset.id;

            // Mostrar Toastify de carga
            Toastify({
                text: "Cargando datos de la nota...",
                duration: 2000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #1e90ff, #3742fa)",
            }).showToast();

            fetch('buscarNotaPorId.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('id').value = data.id;
                document.getElementById('estudiante').value = data.estudiante_id;
                document.getElementById('materia').value = data.materia_id;
                document.getElementById('nota1').value = data.n1;
                document.getElementById('nota2').value = data.n2;
                document.getElementById('nota3').value = data.n3;
                modalEditarNota.show();
                
                // Toastify de éxito
                Toastify({
                    text: "Datos de la nota cargados correctamente",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            })
            .catch(error => {
                console.error('Error:', error);
                Toastify({
                    text: "Error al cargar los datos de la nota",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            });
        }
    });

    document.getElementById('form-editar-nota').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validación de notas (0-20)
        const nota1 = parseFloat(document.getElementById('nota1').value);
        const nota2 = parseFloat(document.getElementById('nota2').value);
        const nota3 = parseFloat(document.getElementById('nota3').value);
        
        if(nota1 < 0 || nota1 > 20 || nota2 < 0 || nota2 > 20 || nota3 < 0 || nota3 > 20) {
            Toastify({
                text: "Las notas deben estar entre 0 y 20",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
            return;
        }

        const formData = {
            id: document.getElementById('id').value,
            estudiante_id: document.getElementById('estudiante').value,
            materia_id: document.getElementById('materia').value,
            nota_1: nota1,
            nota_2: nota2,
            nota_3: nota3
        };


        Toastify({
            text: "Actualizando nota...",
            duration: 2000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #1e90ff, #3742fa)",
        }).showToast();

        fetch('actualizarNota.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                modalEditarNota.hide();
                

                Toastify({
                    text: "Nota actualizada correctamente",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
                

                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                Toastify({
                    text: "Error: " + data.message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: "Error al actualizar la nota",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        });
    });
</script>
</body>
</html>