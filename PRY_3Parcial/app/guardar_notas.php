<?php

require_once '../conexion/db.php';
// capturar los datos del formulario

$estudiante_id = $_POST['estudiante_id'];
$materia_id = $_POST['materia_id'];
$nota_1= $_POST['nota_1'];
$nota_2= $_POST['nota_2'];
$nota_3= $_POST['nota_3'];

$promedio = ($nota_1 + $nota_2 + $nota_3) / 3;

// guardar los datos en la base de datos en la tabla notas
$sql = $pdo->prepare(
    "INSERT INTO notas (estudiante_id, 
                        materia_id, 
                        n1, 
                        n2, 
                        n3, 
                        promedio) 
    VALUES (:e_id, :m_id, :n1, :n2, :n3, :prom)");
$sql->bindParam(':e_id', $estudiante_id);
$sql->bindParam(':m_id', $materia_id);
$sql->bindParam(':n1', $nota_1);
$sql->bindParam(':n2', $nota_2);
$sql->bindParam(':n3', $nota_3);
$sql->bindParam(':prom', $promedio);
$sql->execute();

echo "Notas guardadas correctamente.";
?>