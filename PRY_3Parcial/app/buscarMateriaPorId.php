<?php
require_once '../conexion/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

$sql = "SELECT * FROM materias WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

if($estudiante) {
    echo json_encode($estudiante);
} else {
    echo json_encode(['error' => 'Materia no encontrada']);
}
?>