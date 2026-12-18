<?php
session_start();
require_once 'conexion.php';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $sexo = $_POST['sexo'];
    $telefono = trim($_POST['telefono']);

    if (!empty($nombre) && !empty($email) && !empty($password)) {
        
        // Encriptar la contraseña (¡Seguridad básica!)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Verificar si el correo ya existe
        $stmt = $conn->prepare("SELECT id FROM pacientes WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Este correo ya está registrado.';
        } else {
            // Insertar el nuevo paciente
            $stmt = $conn->prepare("INSERT INTO pacientes (nombre, email, password, fecha_nacimiento, sexo, telefono) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nombre, $email, $password_hash, $fecha_nacimiento, $sexo, $telefono);
            
            if ($stmt->execute()) {
                $exito = '¡Registro exitoso! Ahora puedes iniciar sesión.';
            } else {
                $error = 'Error al registrar: ' . $conn->error;
            }
        }
    } else {
        $error = 'Por favor, llena los campos obligatorios.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pacientes - PROPIEL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Crear Cuenta de Paciente</h3>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <?php if ($exito): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="form-group">
                                <label>Nombre Completo:</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Correo Electrónico:</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Contraseña:</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Fecha de Nacimiento:</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Sexo:</label>
                                <select name="sexo" class="form-control" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Teléfono:</label>
                                <input type="text" name="telefono" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Registrarme</button>
                        </form>
                        
                        <p class="text-center mt-3">
                            ¿Ya tienes cuenta? <a href="index.php">Inicia Sesión</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>