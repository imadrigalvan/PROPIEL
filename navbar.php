<?php
// Aseguramos que la sesión esté iniciada para leer el rol
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detectamos en qué carpeta estamos para arreglar las rutas
$directorio_actual = basename(getcwd());
$es_subcarpeta = ($directorio_actual === 'pacientes' || $directorio_actual === 'especialistas' || $directorio_actual === 'citas' || $directorio_actual === 'historial');
$ruta_base = $es_subcarpeta ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?php echo $ruta_base; ?>index.php">PROPIEL</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mr-auto">
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'paciente'): ?>
            <!-- Menú para Pacientes -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>pacientes/dashboard.php">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>citas/nueva.php">Agendar Cita</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>pacientes/mis-citas.php">Mis Citas</a>
            </li>
        <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'especialista'): ?>
            <!-- Menú para Especialistas -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>especialistas/dashboard.php">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>citas/listar.php?id=<?php echo $_SESSION['usuario_id']; ?>">Mis Citas</a>
            </li>
        <?php endif; ?>
      </ul>
      
      <!-- Botón de Cerrar Sesión / Iniciar Sesión -->
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <li class="nav-item">
                <span class="navbar-text mr-3 text-white">
                    Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                </span>
            </li>
            <li class="nav-item">
                <a class="btn btn-danger btn-sm mt-1" href="<?php echo $ruta_base; ?>logout.php">Cerrar Sesión</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $ruta_base; ?>index.php">Iniciar Sesión</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>