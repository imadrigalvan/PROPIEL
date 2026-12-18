<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'paciente') {
    header('Location: ../index.php');
    exit;
}

$id_paciente = intval($_SESSION['usuario_id']);

$stmt = $conn->prepare("SELECT nombre FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$res = $stmt->get_result();
$paciente = $res->fetch_assoc();
$stmt->close();

if (!$paciente) {
    die("Paciente no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Paciente - PROPIEL</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
  <?php include '../navbar.php'; ?>

  <h2 class="mb-4">Panel del Paciente</h2>

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Bienvenido(a), <?php echo htmlspecialchars($paciente['nombre']); ?></h5>
      <p class="card-text">Desde aquí puedes agendar una nueva cita médica o consultar tus citas existentes.</p>
      <a href="../citas/nueva.php" class="btn btn-success">Agendar cita médica</a>
      <a href="mis-citas.php" class="btn btn-info">Mis citas</a>
    </div>
  </div>
</body>
</html>