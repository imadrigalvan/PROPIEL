<?php
// Evitar que espacios en blanco rompan TCPDF
if (ob_get_length()) {
    ob_end_clean();
}

// Incluir la librería TCPDF y la conexión
require_once '../TCPDF-main/tcpdf.php';
require_once '../conexion.php';

// Validar datos recibidos
if (!isset($_POST['id_paciente'], $_POST['id_especialista'], $_POST['firma_img'])) {
    die("Faltan datos requeridos.");
}

$id_paciente = intval($_POST['id_paciente']);
$id_especialista = intval($_POST['id_especialista']);
$firma_base64 = trim($_POST['firma_img']);

if ($id_paciente <= 0 || $id_especialista <= 0 || strpos($firma_base64, ',') === false) {
    die("Datos inválidos o firma no capturada.");
}

// Extraer datos binarios de la imagen base64
$partes_firma = explode(',', $firma_base64);
$firma_limpia = base64_decode($partes_firma[1]);

if ($firma_limpia === false) {
    die("La firma no es válida.");
}

// Guardar imagen temporal
$ruta_firma_temp = __DIR__ . '/firma_temp.png';
file_put_contents($ruta_firma_temp, $firma_limpia);

// Obtener datos del paciente
$stmt = $conn->prepare("SELECT nombre, fecha_nacimiento, telefono, sexo FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$paciente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$paciente) {
    @unlink($ruta_firma_temp);
    die("Paciente no encontrado.");
}

$edad = 0;
if (!empty($paciente['fecha_nacimiento'])) {
    $edad = (new DateTime())->diff(new DateTime($paciente['fecha_nacimiento']))->y;
}

// Obtener datos del especialista
$stmt = $conn->prepare("SELECT nombre, especialidad, cedula FROM especialistas WHERE id = ?");
$stmt->bind_param("i", $id_especialista);
$stmt->execute();
$especialista = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$especialista) {
    @unlink($ruta_firma_temp);
    die("Especialista no encontrado.");
}

// Escapar texto para HTML
$nom_paciente = htmlspecialchars($paciente['nombre'], ENT_QUOTES, 'UTF-8');
$tel_paciente = htmlspecialchars($paciente['telefono'], ENT_QUOTES, 'UTF-8');
$sexo_paciente = htmlspecialchars($paciente['sexo'], ENT_QUOTES, 'UTF-8');
$nom_especialista = htmlspecialchars($especialista['nombre'], ENT_QUOTES, 'UTF-8');
$esp_especialista = htmlspecialchars($especialista['especialidad'], ENT_QUOTES, 'UTF-8');
$cedula_especialista = htmlspecialchars($especialista['cedula'], ENT_QUOTES, 'UTF-8');

// Crear PDF
$pdf = new TCPDF('P', 'mm', 'LETTER', true, 'UTF-8', false);
$pdf->setMargins(20, 20, 20);
$pdf->setAutoPageBreak(true, 20);
$pdf->setPrintHeader(false);
$pdf->AddPage();

// Logo centrado
$imgWidth = 31.75;
$imgHeight = 31.75;
$imgX = ($pdf->getPageWidth() - $imgWidth) / 2;
$imgY = $pdf->GetY();
$logo_path = __DIR__ . '/../propiel-logo.png';
if (file_exists($logo_path)) {
    $pdf->Image($logo_path, $imgX, $imgY, $imgWidth, $imgHeight);
}
$pdf->setY($imgY + $imgHeight + 5);

// Títulos
$pdf->setFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'CONSENTIMIENTO INFORMADO', 0, 1, 'C');

$pdf->setFont('helvetica', 'B', 11);
$pdf->Cell(0, 8, 'DE ATENCIÓN Y PRESCRIPCIÓN MÉDICA DERMATOLÓGICA', 0, 1, 'C');
$pdf->Ln(2);

// Cuerpo del consentimiento
$html = '
<p align="justify">
Yo <b><u>' . $nom_paciente . '</u></b> autorizo al <b><u>' . $nom_especialista . '</u></b> especialista en 
<b><u>' . $esp_especialista . '</u></b> con cédula <b><u>' . $cedula_especialista . '</u></b> como mi médico tratante. 
Con mi número actual de teléfono <b><u>' . $tel_paciente . '</u></b> y a la edad de <b><u>' . intval($edad) . ' años</u></b> 
de sexo <b><u>' . $sexo_paciente . '</u></b>; acudo a consulta externa de primera vez. Lo cual manifiesto consciente sin presión 
y es mi voluntad acudir con él para mi atención médica.
</p>

<p align="justify">
Para lo cual <i>me interrogará sobre mi enfermedad y comorbilidades, me explorará el área afectada incluyendo el área genital si fuera necesario, 
lo cual lo hará siempre con la presencia de la Enfermera. Así mismo me solicitará estudios de laboratorio y hasta una biopsia de piel según mi enfermedad, 
me prescribirá una receta médica en la que se indicarán los nombres de los medicamentos, forma de uso y tiempo que debo tomarlos, así mismo si fuera necesario 
mandará una cita subsecuente para valorar la evolución de mi enfermedad.</i>
</p>

<p align="justify">
Todo lo anterior apegado a la ética, profesionalismo y responsabilidad y con base en el principio de libertad prescriptiva, de acuerdo a lo establecido 
en las <i>Normas Oficiales Mexicanas aplicables (NOM 001 y NOM 234)</i>.
</p>
';
$pdf->writeHTML($html, true, false, true, false, '');

// Fecha para firma
$dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
$meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

$dia_semana = ucfirst($dias[date('w')]);
$dia = date('d');
$mes_num = date('m');
$anio = date('Y');
$hora = date('h:i a');

$pdf->Ln(8);
$pdf->setFont('helvetica', '', 12);
$pdf->Cell(0, 10, "$dia_semana $dia/$mes_num/$anio siendo las $hora", 0, 1, 'R');

// Firma del paciente
$pdf->Ln(10);
$pdf->setFont('helvetica', '', 12);
$pdf->Cell(0, 10, $paciente['nombre'], 0, 1, 'C');

if (file_exists($ruta_firma_temp)) {
    $pdf->Image($ruta_firma_temp, ($pdf->getPageWidth() - 60) / 2, $pdf->GetY(), 60);
}
$pdf->Ln(35);

// Lugar y fecha con mes en letra (corregido)
$dia_semana = ucfirst($dias[date('w')]);
$dia = date('d');
$mes_letra = ucfirst($meses[date('n') - 1]);
$anio = date('Y');
$hora = date('h:i a');
$fecha_larga = "$dia_semana $dia del $mes_letra del $anio siendo las $hora";

$pdf->Cell(0, 10, 'Zihuatanejo de Azueta, Guerrero a: ' . $fecha_larga, 0, 1, 'R');

// Limpiar nombre para archivo
function limpiar_nombre($cadena) {
    $no_permitidas = ['Á','É','Í','Ó','Ú','Ñ','á','é','í','ó','ú','ñ'];
    $permitidas = ['A','E','I','O','U','N','a','e','i','o','u','n'];
    $cadena = str_replace($no_permitidas, $permitidas, $cadena);
    return preg_replace('/[^A-Za-z0-9_\-]/', '_', $cadena);
}

$nombre_limpio = limpiar_nombre($paciente['nombre']);
$nombre_archivo = 'Consentimiento_' . $nombre_limpio . '.pdf';

$carpeta_pdfs = __DIR__ . '/pdfs-firmados';
if (!file_exists($carpeta_pdfs)) {
    mkdir($carpeta_pdfs, 0777, true);
}

$ruta_guardado = $carpeta_pdfs . '/' . $nombre_archivo;

// Guardar en servidor y mostrar en navegador
$pdf->Output($ruta_guardado, 'F');
$pdf->Output($nombre_archivo, 'I');

// Borrar firma temporal
@unlink($ruta_firma_temp);
?>