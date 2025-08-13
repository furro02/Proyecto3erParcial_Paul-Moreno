<?php
$host = 'localhost';
$dbname = 'proyecto';
$username = 'CRUD USUARIO';
$password = '12346';
$charset ='utf8';
$dsn="mysql:host = $host;dbname=$dbname;charset=$charset";
try{
    $pdo = new PDO($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  //  echo "Connected successfully to the database";
}catch(PDOException $e){
    die("Connection failed: " . $e->getMessage());
}
?>