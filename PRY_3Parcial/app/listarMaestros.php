<?php 
require_once '../conexion/db.php';
$sql = "SELECT * FROM maestros";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTA DE MAESTROS</title>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="text-end">
                        <h1 class="h2 fw-bold text-primary mb-1 d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-2a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm9 11a1 1 0 0 1-2 0v-2a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v2a1 1 0 0 1-2 0v-2a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v2z"/>
                            </svg>
                            Lista de Maestros
                        </h1>
                        <p class="text-muted mb-0">Gestión completa de maestros registrados</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabla-usuarios">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">ID</th>
                            <th class="py-3">Nombre</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Título Académico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                            <tr id="fila-<?php echo $user['id']; ?>">
                                <td class="ps-4 fw-semibold"><?php echo $user['id']; ?></td>
                                <td><?php echo $user['nombre']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['titulo']; ?></td>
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