<?php 

    require_once '../conexion/db.php';
    // recibir datos por json
    $request =  json_decode(file_get_contents("php://input"), true);

    $id= $request['id'];
    $nombre = $request['nombre'];
    $email = $request['email'];
    $titulo = $request['titulo'];
    $edad = $request['edad'];

    // prepara mi query
    $consulta = "UPDATE maestros SET nombre=:nombre, email=:email, titulo=:titulo, edad=:edad WHERE id=:id";
    // ejecutar la consulta
    $stmt = $pdo->prepare($consulta);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':edad', $edad);
    $stmt->execute();
  
    // imprimir datos recibidos
    echo json_encode(['message' => 'Maestro actualizado correctamente.']);


?>