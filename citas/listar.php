<?php
require_once '../conexion.php';

$id_especialista = $_GET['id'] ?? null;
if (!$id_especialista) {
    die("Falta el ID del especialista.");
}

// Actualizar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cita_id'])) {
    $cita_id = $_POST['cita_id'];
    $nuevo_estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];

    $stmt = $conn->prepare("UPDATE citas SET estado = ?, observaciones = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nuevo_estado, $observaciones, $cita_id);
    $stmt->execute();
    
    header("Location: listar.php?id=" . $id_especialista . "&update=1");
    exit;
}

// Obtener el nombre del especialista
$stmt = $conn->prepare("SELECT nombre, especialidad FROM especialistas WHERE id = ?");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$esp = $stmt->get_result()->fetch_assoc();

// Obtener todas las citas del especialista
$stmt = $conn->prepare("SELECT c.*, p.nombre AS paciente FROM citas c JOIN pacientes p ON c.id_paciente = p.id WHERE c.id_especialista = ? ORDER BY c.fecha ASC");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Citas - PROPIEL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

 <?php include '../navbar.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
       
    </div>

    <?php if (isset($_GET['update']) && $_GET['update'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Cita actualizada correctamente.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center">
                <thead class="thead-dark">
                    <tr>
                        <th>Paciente</th>
                        <th>Fecha y Hora</th>
                        <th>Motivo de Consulta</th>
                        <th>Estado</th>
                        <th>Observaciones (Médico)</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <form method="POST">
                                <input type="hidden" name="cita_id" value="<?php echo $row['id']; ?>">
                                
                                <td class="align-middle">
                                    <?php echo htmlspecialchars($row['paciente']); ?>
                                </td>
                                <td class="align-middle">
                                    <?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?>
                                </td>
                                <td class="align-middle text-left">
                                    <?php echo htmlspecialchars($row['motivo']); ?> <!-- ¡AQUÍ ESTÁ EL MOTIVO! -->
                                </td>
                                <td class="align-middle">
                                    <select name="estado" class="form-control" required>
                                        <?php 
                                        $estados = ['Pendiente', 'Confirmada', 'Rechazada', 'Reprogramada', 'Completada', 'Cancelada'];
                                        foreach ($estados as $estado) {
                                            $selected = ($estado === $row['estado']) ? 'selected' : '';
                                            echo "<option value=\"$estado\" $selected>$estado</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="align-middle">
                                    <textarea name="observaciones" class="form-control" rows="2" placeholder="Escribe aquí..."><?php echo htmlspecialchars($row['observaciones'] ?? ''); ?></textarea>
                                </td>
                                <td class="align-middle">
                                    <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                                </td>
                            </form>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No hay citas registradas para este Especialista.</div>
    <?php endif; ?>

    <!-- Scripts de Bootstrap (necesarios para cerrar las alertas) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>