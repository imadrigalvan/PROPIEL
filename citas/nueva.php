<?php
session_start();
require_once '../conexion.php'; 

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'paciente') {
    header('Location: ../index.php');
    exit;
}

// Siempre el paciente logueado
$id_paciente = intval($_SESSION['usuario_id']);

// Obtener nombre del paciente para mostrar
$nombre_paciente = '';
$stmt_p = $conn->prepare("SELECT nombre FROM pacientes WHERE id = ?");
$stmt_p->bind_param("i", $id_paciente);
$stmt_p->execute();
$res_p = $stmt_p->get_result();
if ($row_p = $res_p->fetch_assoc()) {
    $nombre_paciente = $row_p['nombre'];
}
$stmt_p->close();

$mensaje = '';
$tipo_alerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_especialista = intval($_POST['id_especialista']);
    $fecha = trim($_POST['fecha']);
    $motivo = trim($_POST['motivo']);

    if (!empty($id_especialista) && !empty($fecha) && !empty($motivo)) {
        $fecha_mysql = str_replace('T', ' ', $fecha) . ':00';
        $fecha_actual = date('Y-m-d H:i:s');

        if ($fecha_mysql < $fecha_actual) {
            $mensaje = "No puedes agendar una cita en el pasado.";
            $tipo_alerta = "danger";
        } else {
            $sql = "INSERT INTO citas (id_paciente, id_especialista, fecha, motivo, estado) VALUES (?, ?, ?, ?, 'Pendiente')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiss", $id_paciente, $id_especialista, $fecha_mysql, $motivo);

            if ($stmt->execute()) {
                header('Location: ../pacientes/mis-citas.php?exito=1');
                exit;
            } else {
                $mensaje = "Error al guardar: " . $conn->error;
                $tipo_alerta = "danger";
            }
        }
    } else {
        $mensaje = "Por favor, llena todos los campos.";
        $tipo_alerta = "warning";
    }
}

// Especialistas
$especialistas = [];
$sql = "SELECT id, nombre, especialidad FROM especialistas ORDER BY especialidad";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $especialistas[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita - PROPIEL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <?php include '../navbar.php'; ?> 

    <h2>Agendar Cita</h2>
    <p class="lead">Paciente: <strong><?php echo htmlspecialchars($nombre_paciente); ?></strong></p>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-<?php echo $tipo_alerta; ?>">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="bg-light p-4 rounded border">
        <div class="form-group">
            <label>Selecciona un especialista:</label>
            <select name="id_especialista" class="form-control" required>
                <option value="">--Seleccionar--</option>
                <?php foreach ($especialistas as $e): ?>
                    <option value="<?php echo $e['id']; ?>">
                        <?php echo htmlspecialchars($e['nombre'] . " - " . $e['especialidad']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Fecha y hora:</label>
            <input type="datetime-local" name="fecha" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Motivo de la cita:</label>
            <textarea name="motivo" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success btn-block">Agendar</button>
    </form>
</body>
</html>