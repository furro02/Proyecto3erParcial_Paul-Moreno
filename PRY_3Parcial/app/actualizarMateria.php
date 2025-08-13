<?php 

    require_once '../conexion/db.php';
    // recibir datos por json
    $request =  json_decode(file_get_contents("php://input"), true);

    $id= $request['id'];
    $maestro_id= $request['maestro_id'];
    $nombre = $request['nombre'];
    $nrc = $request['nrc'];


    // prepara mi query
    $consulta = "UPDATE materias SET maestro_id=:maestro_id, nombre=:nombre, nrc=:nrc WHERE id=:id";
    // ejecutar la consulta
    $stmt = $pdo->prepare($consulta);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':maestro_id', $maestro_id);    
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':nrc', $nrc);

    $stmt->execute();
  
    // imprimir datos recibidos
    echo json_encode(['message' => 'Materia actualizado correctamente.']);


?>