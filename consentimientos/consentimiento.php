<?php
require_once '../conexion.php';

$id_paciente = isset($_GET['id_paciente']) ? intval($_GET['id_paciente']) : 0;
$id_especialista = isset($_GET['id_especialista']) ? intval($_GET['id_especialista']) : 0;

if ($id_paciente <= 0 || $id_especialista <= 0) {
    die("Faltan datos del paciente o del especialista.");
}

// Obtener datos del paciente por ID
$stmt = $conn->prepare("SELECT nombre, fecha_nacimiento, telefono, sexo FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$paciente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$paciente) {
    die("Paciente no encontrado.");
}

// Calcular la edad del paciente
$edad = 0;
if (!empty($paciente['fecha_nacimiento'])) {
    $nacimiento = new DateTime($paciente['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;
}

// Obtener los datos del especialista
$stmt = $conn->prepare("SELECT nombre, especialidad, cedula FROM especialistas WHERE id = ?");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$especialista = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$especialista) {
    die("Especialista no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consentimiento Informado</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    canvas {
      border: 1px solid #000;
      cursor: crosshair;
      touch-action: none;
    }
  </style>
</head>
<body class="container mt-4">

  <div class="text-center">
    <img src="../propiel-logo.png" class="img-fluid w-25" style="max-width: 180px;" alt="LOGO propiel">
  </div>

  <h3 class="text-center font-weight-bold">CONSENTIMIENTO FIRMADO</h3>
  <h4 class="text-center pb-3">DE ATENCIÓN Y PRESCRIPCIÓN MÉDICA DERMATOLÓGICA</h4>

  <p class="text-justify">
    Yo <span class="font-weight-bold"><u><?php echo htmlspecialchars($paciente['nombre'], ENT_QUOTES, 'UTF-8'); ?></u></span>
    autorizo al <span class="font-weight-bold"><u><?php echo htmlspecialchars($especialista['nombre'], ENT_QUOTES, 'UTF-8'); ?></u></span>
    especialista en <span class="font-weight-bold"><u><?php echo htmlspecialchars($especialista['especialidad'], ENT_QUOTES, 'UTF-8'); ?></u></span>
    con cédula <span class="font-weight-bold"><u><?php echo htmlspecialchars($especialista['cedula'], ENT_QUOTES, 'UTF-8'); ?></u></span>
    como mi médico tratante. Con mi número actual de teléfono <span class="font-weight-bold"><u><?php echo htmlspecialchars($paciente['telefono'], ENT_QUOTES, 'UTF-8'); ?></u></span>
    y a la edad de <span class="font-weight-bold"><u><?php echo intval($edad); ?> años</u></span> de sexo <span class="font-weight-bold"><u><?php echo htmlspecialchars($paciente['sexo'], ENT_QUOTES, 'UTF-8'); ?></u></span>;
    acudo a consulta externa de primera vez. Lo cual manifiesto consciente sin presión y es mi voluntad acudir con él para mi atención médica.

    Para lo cual <span class="font-italic">me interrogará sobre mi enfermedad y comorbilidades, me explorará el área afectada incluyendo el área genital si fuera necesario, lo cual lo hará siempre con la presencia de la Enfermera.
    Así mismo me solicitará estudios de laboratorio y hasta una biopsia de piel según mi enfermedad, me prescribirá una receta médica en la que se indicarán los nombres de los medicamentos, forma de uso y tiempo que debo tomarlos,
    así mismo si fuera necesario mandará una cita subsecuente para valorar la evolución de mi enfermedad.</span>

    Todo lo anterior apegado a la ética, profesionalismo y responsabilidad y con base en el principio de libertad prescriptiva, de acuerdo a lo establecido en las
    <span class="font-italic">Normas Oficiales Mexicanas aplicables (NOM 001 y NOM 234).</span>
  </p>

  <form target="_blank" onsubmit="return guardarFirma()" action="generar_consentimiento.php" method="POST" class="text-center">
    <input type="hidden" name="id_paciente" value="<?php echo $id_paciente; ?>">
    <input type="hidden" name="id_especialista" value="<?php echo $id_especialista; ?>">
    <input type="hidden" name="firma_img" id="firma_img">

    <label class="font-weight-bold">Firma del paciente:</label><br>
    <canvas id="firma" width="300" height="150"></canvas><br>

    <button type="submit" class="btn btn-primary mt-2">Generar PDF</button>
    <button type="button" class="btn btn-secondary mt-2 ml-2" onclick="limpiarFirma()">Limpiar Firma</button>
  </form>

  <script>
    const canvas = document.getElementById("firma");
    const ctx = canvas.getContext("2d");
    let dibujando = false;
    let tieneTrazo = false;

    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#000";

    canvas.addEventListener("mousedown", (e) => {
      dibujando = true;
      tieneTrazo = true;
      ctx.beginPath();
      ctx.moveTo(e.offsetX, e.offsetY);
    });

    canvas.addEventListener("mousemove", (e) => {
      if (!dibujando) return;
      ctx.lineTo(e.offsetX, e.offsetY);
      ctx.stroke();
    });

    canvas.addEventListener("mouseup", () => {
      dibujando = false;
      ctx.closePath();
    });

    canvas.addEventListener("touchstart", function(e) {
      e.preventDefault();
      const touch = e.touches[0];
      const pos = getTouchPos(canvas, touch);
      tieneTrazo = true;
      ctx.beginPath();
      ctx.moveTo(pos.x, pos.y);
      dibujando = true;
    });

    canvas.addEventListener("touchmove", function(e) {
      e.preventDefault();
      if (!dibujando) return;
      const touch = e.touches[0];
      const pos = getTouchPos(canvas, touch);
      ctx.lineTo(pos.x, pos.y);
      ctx.stroke();
    });

    canvas.addEventListener("touchend", function(e) {
      e.preventDefault();
      dibujando = false;
      ctx.closePath();
    });

    function getTouchPos(canvas, touch) {
      const rect = canvas.getBoundingClientRect();
      return {
        x: touch.clientX - rect.left,
        y: touch.clientY - rect.top
      };
    }

    function limpiarFirma() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      tieneTrazo = false;
    }

    function guardarFirma() {
      if (!tieneTrazo) {
        alert("Por favor, dibuja tu firma antes de generar el PDF.");
        return false;
      }
      document.getElementById("firma_img").value = canvas.toDataURL("image/png");
      return true;
    }
  </script>

</body>
</html>