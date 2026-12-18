<?php
require_once '../conexion.php';

$id_especialista = $_GET['id'] ?? null;
if (!$id_especialista) {
    die("Falta el ID del especialista.");
}

// Obtener el nombre del especialista
$stmt = $conn->prepare("SELECT nombre, especialidad FROM especialistas WHERE id = ?");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$esp = $stmt->get_result()->fetch_assoc();

if (!$esp) {
    die("Especialista no encontrado.");
}

// Obtener pacientes con citas relacionadas
$stmt = $conn->prepare("
    SELECT DISTINCT p.id, p.nombre AS paciente, c.fecha, c.motivo, c.estado, c.observaciones 
    FROM citas c 
    JOIN pacientes p ON c.id_paciente = p.id 
    WHERE c.id_especialista = ? 
    ORDER BY c.fecha DESC
");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$pacientes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes atendidos por <?php echo htmlspecialchars($esp['nombre']);?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous"> 
</head>
<body class="container mt-4">
    <?php include '../navbar.php'; ?> 

<br>
    <a href="nuevo.php?id_especialista=<?php echo $id_especialista;?>" class="btn btn-success mb-3"> + Agregar Nuevo Historial Medico</a>

    <?php if ($pacientes->num_rows > 0): ?>
        <table class="table table-bordered text-center mt-3">
            <thead class="thead-dark">
                <tr>
                    <th> Nombre del Paciente</th>
                    <th>motivo</th>
                    <th>Estado</th>
                    <th>Observaciones (de la primera cita)</th>
                    <th>Historial medico</th>
                   
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $pacientes->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['paciente']);?></td>
                        <td><?php echo htmlspecialchars($row['motivo']);?></td>
                        <td><?php echo htmlspecialchars($row['estado']);?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['observaciones']));?></td>
                        <td>
                            <a href="historial.php?id_paciente=<?php echo $row['id']; ?>&id_especialista=<?php echo $id_especialista; ?>" class="btn btn-sm btn-primary">Ver Historial</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No hay pacientes con citas  registradas para este especialista.</div>
    <?php endif; ?>
</body>
</html>