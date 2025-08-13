<?php
require_once '../conexion/db.php';
// capturar los datos del formulario

$maestro_id = $_POST['maestro_id'];
$nombre = $_POST['nombre'];
$nrc= $_POST['nrc'];
$sql = $pdo->prepare(
    "INSERT INTO materias (maestro_id, 
                        nombre,nrc) 
    VALUES (:m_id, :nombre, :nrc)");
$sql->bindParam(':m_id', $maestro_id);
$sql->bindParam(':nombre', $nombre);
$sql->bindParam(':nrc', $nrc);
$sql->execute();

echo "Materia guardadas correctamente.";
?>