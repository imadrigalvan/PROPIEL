<?php
// Importar la librería FPDF para generar archivos PDF
require_once '../fpdf/fpdf.php';

// Importar el archivo de conexión a la base de datos
require_once '../conexion.php';

// Obtener los parámetros de la URL utilizando el id del paciente y la especialidad
$id_paciente = $_GET['id'] ?? 0;
$especialidad = $_GET['especialista'] ?? '';

// Verificar si se proporcionaron los parámetros necesarios
if (!$id_paciente || !$especialidad) {
    die("Faltan parámetros para generar el historial");
}

// Consulta SQL para obtener los datos del historial médico del paciente por especialidad
$sql = "
    SELECT 
        p.nombre, 
        p.fecha_nacimiento, 
        h.fecha, 
        h.diagnostico, 
        h.tratamiento, 
        h.observaciones, 
        e.nombre AS especialista, 
        e.especialidad 
    FROM historial_medico h 
    JOIN pacientes p ON h.id_paciente = p.id 
    JOIN especialistas e ON h.id_especialista = e.id 
    WHERE h.id_paciente = ? AND e.especialidad = ?
";

// preparar y ejecutar la consulta de forma segura
$stmt = $conn->prepare($sql);
$stmt->bind_param('is', $id_paciente, $especialidad);
$stmt->execute();
$result = $stmt->get_result();

// --- INICIO DE LA GENERACIÓN DEL PDF ---
$pdf = new FPDF(); 
$pdf->AddPage(); 

// 1. ENCABEZADO PROFESIONAL CON LOGO
// Insertamos el logo (ruta, posición X, posición Y, ancho en mm)
$pdf->Image('propiel-logo.png', 10, 10, 30); 

$pdf->SetFont('Arial', 'B', 18); 
$pdf->SetY(15); // Bajamos un poco el texto para que no choque con el logo
$pdf->Cell(0, 10, utf8_decode('PROPIEL - Clínica Médica'), 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->SetY(25); // Ajustamos la altura del subtítulo
$pdf->Cell(0, 8, utf8_decode('Reporte de Historial Médico'), 0, 1, 'C');

$pdf->Ln(10); // Espacio


// 2. TÍTULO DE LA ESPECIALIDAD
$pdf->SetFont('Arial', 'B', 14); 
$pdf->Cell(0, 10, utf8_decode('Historial Médico - ' . ucfirst($especialidad)), 0, 1, 'L');
$pdf->Ln(5); 

$registro_encontrado = false; 

// 3. ITERAR POR CADA REGISTRO DEL HISTORIAL
while ($row = $result->fetch_assoc()) {
    $registro_encontrado = true;

    // Formatear fechas y calcular edad
    $fecha_formateada = date('d/m/Y', strtotime($row['fecha']));
    $fecha_nac = new DateTime($row['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($fecha_nac)->y;
    $fecha_nac_formateada = $fecha_nac->format('d/m/Y');

    // Datos del paciente
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, utf8_decode("Paciente: ") . utf8_decode($row['nombre']), 0, 1);
    
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 8, utf8_decode("Fecha de nacimiento: $fecha_nac_formateada | Edad: $edad años"), 0, 1);
    $pdf->Cell(0, 8, utf8_decode("Médico tratante: " . $row['especialista']), 0, 1);
    $pdf->Cell(0, 8, utf8_decode("Fecha de consulta: " . $fecha_formateada), 0, 1);
    
    // Línea separadora
    $pdf->Cell(0, 5, "________________________________________________________________________", 0, 1);

    // Contenido clínico
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->MultiCell(0, 8, utf8_decode("Diagnóstico:"));
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 8, utf8_decode($row['diagnostico']));
    
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->MultiCell(0, 8, utf8_decode("Tratamiento:"));
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 8, utf8_decode($row['tratamiento']));
    
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->MultiCell(0, 8, utf8_decode("Observaciones:"));
    $pdf->SetFont('Arial', '', 11);
    // Si observaciones está vacío, muestra un texto por defecto
    $pdf->MultiCell(0, 8, utf8_decode($row['observaciones'] ?? 'Sin observaciones.')); 
    
    $pdf->Ln(10); // Espacio entre registros
}

// 4. SI NO HAY REGISTROS
if (!$registro_encontrado) {
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode("No se encontraron entradas del historial médico para esta especialidad."), 0, 1);
}

// 5. SALIDA DEL DOCUMENTO PDF
$pdf->Output();
?>