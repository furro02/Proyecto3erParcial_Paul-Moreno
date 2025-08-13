<?php 

    require_once '../conexion/db.php';
    // recibir datos por json
    $request =  json_decode(file_get_contents("php://input"), true);

    $id= $request['id'];

    // prepara mi query
    $consulta = "DELETE FROM materias WHERE id = :id";
    // ejecutar la consulta
    $stmt = $pdo->prepare($consulta);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // imprimir datos recibidos
    echo json_encode(
        [
            'message' => 'Materia eliminada correctamente en bd.'
        ]
    );


?>