<?php 
require_once '../conexion/db.php';

// Get the raw POST data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data === null) {
    // If JSON decoding fails, try regular POST
    $data = $_POST;
}

// Validate required fields
if (!isset($data['id'], $data['estudiante_id'], $data['materia_id'], 
          $data['nota_1'], $data['nota_2'], $data['nota_3'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

try {
    // Prepare the query
    $consulta = "UPDATE notas SET 
                estudiante_id = :estudiante_id, 
                materia_id = :materia_id, 
                n1 = :n1, 
                n2 = :n2, 
                n3 = :n3,
                promedio = (:n1 + :n2 + :n3) / 3
                WHERE id = :id";
    
    // Execute the query
    $stmt = $pdo->prepare($consulta);
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':estudiante_id', $data['estudiante_id']);
    $stmt->bindParam(':materia_id', $data['materia_id']);
    $stmt->bindParam(':n1', $data['nota_1']);
    $stmt->bindParam(':n2', $data['nota_2']);
    $stmt->bindParam(':n3', $data['nota_3']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Nota actualizada correctamente',
            'promedio' => ($data['nota_1'] + $data['nota_2'] + $data['nota_3']) / 3
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al ejecutar la consulta']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>