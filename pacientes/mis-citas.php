<?php
session_start();
require_once '../conexion.php';

// 1. Verificar que sea un paciente logueado
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'paciente') {
    header('Location: ../index.php');
    exit;
}

// 2. Tomamos el ID de la URL (?id=...) o, si no viene, el de la sesión
$id_paciente = isset($_GET['id']) && $_GET['id'] !== '' 
    ? intval($_GET['id']) 
    : intval($_SESSION['usuario_id']);

// 3. Obtener el nombre del paciente seleccionado
$stmt = $conn->prepare("SELECT nombre FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$res = $stmt->get_result();
$paciente = $res->fetch_assoc();

if (!$paciente) {
    die("Paciente no encontrado.");
}

// 4. Obtener citas del paciente seleccionado
$stmt = $conn->prepare("SELECT c.fecha, c.motivo, c.estado, c.observaciones, 
                               e.id AS id_especialista, e.nombre AS especialista, e.especialidad 
                        FROM citas c 
                        JOIN especialistas e ON c.id_especialista = e.id 
                        WHERE c.id_paciente = ? 
                        ORDER BY c.fecha DESC");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$citas = $stmt->get_result();

$es_titular = ($id_paciente == intval($_SESSION['usuario_id']));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Citas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <?php include '../navbar.php'; ?> 
    <br>

    <h4>Citas de: <span class="text-primary"><?php echo htmlspecialchars($paciente['nombre']); ?></span></h4>

    <?php if (!$es_titular): ?>
        <div class="alert alert-info">
            Estás viendo las citas de un familiar. 
            <a href="mis-citas.php" class="alert-link">Volver a mis citas</a>
        </div>
    <?php endif; ?>

    <?php if ($citas->num_rows > 0): ?>
      <table class="table table-bordered text-center">
        <thead class="thead-dark">
            <tr>
                <th>Especialista</th>
                <th>Especialidad</th>
                <th>Fecha</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Historial Medico</th>
                <th>Carta consentimientos</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $citas->fetch_assoc()): 
                $url_pdf = "../plantilla-pdf/historial_pdf.php?id=" . urlencode($id_paciente) . "&especialista=" . urlencode($row['especialidad']);
                $url_consentimiento = "../consentimientos/consentimiento.php?id_paciente=" . urlencode($id_paciente) . "&id_especialista=" . urlencode($row['id_especialista']);
            ?>
                <tr>
                    <td class="align-middle"><?php echo htmlspecialchars($row['especialista']); ?></td>
                    <td class="align-middle"><?php echo htmlspecialchars($row['especialidad']); ?></td>
                    <td class="align-middle"><?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?></td>
                    <td class="align-middle"><?php echo htmlspecialchars($row['motivo']); ?></td>
                    <td class="align-middle"><?php echo htmlspecialchars($row['estado']); ?></td>
                    <td class="align-middle"><?php echo nl2br(htmlspecialchars($row['observaciones'] ?? '')); ?></td>
                    <td class="align-middle">
                        <a href="<?php echo $url_pdf; ?>" target="_blank" class="btn btn-sm btn-outline-primary">PDF</a>
                    </td>
                    <td class="align-middle">
                        <a href="<?php echo $url_consentimiento; ?>" target="_blank" class="btn btn-outline-info btn-sm">Consentimiento</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
        <div class="alert alert-info">No hay citas registradas para este paciente.</div>
    <?php endif; ?>
</body>
</html>