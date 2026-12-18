<?php
$host='localhost';
$user='root';
$password='';
$dbname='propiel2';

$conn= new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die('Error de conexion:' . $conn->connect_error);
}
?>