<?php 

    require_once '../conexion/db.php';
    // recibir datos por json
    $request =  json_decode(file_get_contents("php://input"), true);

    $id= $request['id'];

    // prepara mi query
    $consulta = "DELETE FROM estudiantes WHERE id = :id";
    // ejecutar la consulta
    $stmt = $pdo->prepare($consulta);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // imprimir datos recibidos
    echo json_encode(
        [
            'message' => 'Usuario eliminado correctamente en bd.'
        ]
    );


?>