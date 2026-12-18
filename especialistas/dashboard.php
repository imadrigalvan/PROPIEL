<?php
session_start();
require_once '../conexion.php';

// Verificar que el usuario esté logueado y sea especialista
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'especialista') {
    header('Location: ../index.php');
    exit;
}

$especialista_id = $_SESSION['usuario_id'];
$nombre_especialista = $_SESSION['usuario_nombre'];
$especialidad = $_SESSION['especialidad'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Especialista</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
     <?php include '../navbar.php'; ?>
    <h2>Bienvenido Dr(a). <?php echo htmlspecialchars($nombre_especialista); ?></h2>
    <p>Especialidad: <?php echo htmlspecialchars($especialidad); ?></p>
    <ul class="list-group mt-4">
        <li class="list-group-item">
            <a href="../citas/listar.php?id=<?php echo $especialista_id; ?>">Ver Citas</a>
        </li>
        <li class="list-group-item">
            <a href="../historial/ver.php?id=<?php echo $especialista_id; ?>">Historiales Clínicos</a>
        </li>
        <li class="list-group-item">
            <a href="../logout.php">Cerrar Sesión</a>
        </li>
    </ul>
</body>
</html>