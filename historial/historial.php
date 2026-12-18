<?php
require_once '../conexion.php';

$id_paciente = $_GET['id_paciente'] ?? null;
$id_especialista = $_GET['id_especialista'] ?? null;

if (!$id_paciente || !$id_especialista) {
    die("Faltan parametros necesarios.");
}

$stmt = $conn->prepare("SELECT nombre FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id_paciente); 
$stmt->execute();
$paciente = $stmt->get_result()->fetch_assoc();

if (!$paciente) {
    die("Paciente no encontrado.");
}

$stmt = $conn->prepare("SELECT nombre, especialidad FROM especialistas WHERE id = ?");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$especialista = $stmt->get_result()->fetch_assoc();

if (!$especialista) {
    die("Especialista no encontrado.");
}

$stmt = $conn->prepare("SELECT fecha, diagnostico, tratamiento, observaciones FROM historial_medico WHERE id_paciente = ? AND id_especialista = ? ORDER BY fecha DESC");
$stmt->bind_param("ii", $id_paciente, $id_especialista);
$stmt->execute();
$resultado = $stmt->get_result(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Medico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4"> 
    <h3>Historial Clinico de: <?php echo htmlspecialchars($paciente['nombre']); ?> atendido por: <?php echo htmlspecialchars($especialista['nombre']) . " (" . htmlspecialchars($especialista['especialidad']) . ")";?></h3>

<body>
    <?php include '../navbar.php'; ?> 

    <?php if ($resultado->num_rows > 0) :  ?>
        <table class="table table-bordered mt-3 text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Diagnostico</th>
                    <th>Tratamiento</th>
                    <th>Observaciones clinicas</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultado->fetch_assoc()) :  ?>
                    <tr>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['fecha']))); ?></td>
                        <td><?php echo htmlspecialchars($row['diagnostico']);?></td> 
                        <td><?php echo nl2br(htmlspecialchars($row['tratamiento']));?></td> 
                        <td><?php echo nl2br(htmlspecialchars($row['observaciones']));?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else : ?>
        <div class="alert alert-warning">No hay registros de historial medico para este paciente con este especialista.</div>
    <?php endif; ?>    
</body>
</html>