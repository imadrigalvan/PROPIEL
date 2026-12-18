# PROPIEL - Sistema de Gestión de Citas Médicas

Sistema web en PHP y MySQL/MariaDB para la gestión de citas médicas dermatológicas, con generación de consentimientos informados firmados en PDF.

## Funcionalidades principales
- Inicio de sesión por roles (paciente / especialista).
- Agendamiento de citas por especialista, fecha y motivo.
- Panel de "Mis citas" por paciente.
- Carta de Consentimiento Informado con firma digital (canvas) y exportación a PDF (TCPDF).
- Historial médico en PDF.

## Tecnologías
- PHP 8
- MySQL / MariaDB (`propiel2`)
- HTML, CSS, JavaScript, Bootstrap 4
- TCPDF

## Instalación local
1. Clona el repositorio.
2. Crea la base de datos `propiel2` e importa `database/propiel2.sql`.
3. Configura los datos de conexión en `conexion.php`.
4. Coloca el proyecto en `htdocs` y ábrelo en:
   `http://localhost/PROPIEL/`

## Autor
**imadrigalvan**  
GitHub: [@imadrigalvan](https://github.com/imadrigalvan)

**Librería TCPDF ( es necesaria para generar los PDFs):**
   Por su tamaño, la librería no se incluye en el repositorio. Descárgala desde su sitio oficial:
   - https://github.com/tecnickcom/TCPDF
   - Descomprímela y renómbrala a `TCPDF-main` en la raíz del proyecto (al mismo nivel que `conexion.php`).
