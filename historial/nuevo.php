<?php
require_once '../conexion.php';

$id_especialista = $_GET['id_especialista'] ?? null;
if (!$id_especialista){
    die("Falta el ID del Especialista");
}

// Obtener lista de pacientes
$pacientes = [];
$result = $conn->query("SELECT id, nombre FROM pacientes ORDER BY nombre ASC");
while ($row = $result->fetch_assoc()) {
    $pacientes[] = $row;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = $_POST['id_paciente'] ?? '';
    $id_especialista_post = $_POST['id_especialista'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $diagnostico = trim($_POST['diagnostico'] ?? '');
    $tratamiento = trim($_POST['tratamiento'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');

    if ($id_paciente && $id_especialista_post && $fecha && $diagnostico && $tratamiento) {
        $sql = "INSERT INTO historial_medico (id_paciente, id_especialista, fecha, diagnostico, tratamiento, observaciones) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("iissss", $id_paciente, $id_especialista_post, $fecha, $diagnostico, $tratamiento, $observaciones);
            if ($stmt->execute()) {
                $mensaje = "Historial guardado correctamente.";
            } else {
                $mensaje = "Error al guardar el Historial: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = "Error en la preparación de la consulta: " . $conn->error;
        }
    } else {
        $mensaje = "Todos los campos excepto Observaciones son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Historial Medico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>

<!-- Llamamos al navbar (como estamos en una subcarpeta, usamos ../) -->
    <?php include '../navbar.php'; ?> 

 

    <div class="container mt-4">
        <h2>Registrar Nuevo Historial Medico</h2>
        
        <?php if (!empty($mensaje)) : ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <form method="POST" class="border p-4 bg-light">
            <input type="hidden" name="id_especialista" value="<?php echo htmlspecialchars($id_especialista); ?>">
            
            <div class="form-group">
                <label for="id_paciente">Paciente</label>
                <select name="id_paciente" class="form-control" required>
                    <option value="">Seleccione paciente</option>
                    <?php foreach ($pacientes as $p) : ?>
                        <option value="<?php echo $p['id'];?>"><?php echo htmlspecialchars($p['nombre']);?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fecha">Fecha</label>
                <input type="date" name="fecha" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="diagnostico">Diagnostico</label>
                <textarea name="diagnostico" class="form-control" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="tratamiento">Tratamiento</label> <!-- Corregido -->
                <textarea name="tratamiento" class="form-control" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="observaciones">Observaciones (opcional)</label> <!-- Corregido -->
                <textarea name="observaciones" class="form-control"></textarea>
            </div>
            
            <button type="submit" class="btn btn-success">Guardar Historial</button>
            <!-- ¡AQUÍ ESTÁ LA CORRECCIÓN DE LA URL! -->
            <a href="ver.php?id=<?php echo $id_especialista; ?>" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</body>
</html>