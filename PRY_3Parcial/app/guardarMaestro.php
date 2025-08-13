<?php
// conecar a base de datos con conexion/db.php
require_once '../conexion/db.php';

// recibir los datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // recbir los datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $edad = $_POST['edad'] ?? '';
    
    //  ingresar los datos en la base de datos
    $sql = "INSERT INTO maestros (nombre, email, titulo, edad) VALUES (:nombre, :email, :titulo, :edad)";
    // enviar varias con binparam para evitar inyeccion sql
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':edad', $edad);
    // ejecutar la consulta
    if ($stmt->execute()) {
        exit;
    } else {
        echo "Error al crear el usuario.";
    }
}

?>