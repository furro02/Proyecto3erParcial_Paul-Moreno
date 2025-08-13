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
    <link href="./public/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@magicbruno/swalstrap5@1.0.8/dist/js/swalstrap5_all.min.js"></script>
    <style>
        .card-action {
            transition: all 0.3s ease;
            border-radius: 10px;
        }
        .card-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .form-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
        }
        .btn-icon {
            display: inline-flex;
            align-items: center;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container py-5">
        <div class="table-container">
            <div class="page-header">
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
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="./public/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>