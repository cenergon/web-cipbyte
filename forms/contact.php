<?php
// Habilitar la visualización de errores (solo para desarrollo, quitar en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Definir la ruta a la carpeta src de PHPMailer
$PHPMailerPath = __DIR__ . '/../assets/vendor/PHPMailer/src/';

// Verificar que los archivos de PHPMailer existan
if (!file_exists($PHPMailerPath . 'PHPMailer.php')) {
    die("No se encontró PHPMailer en: " . $PHPMailerPath);
}

// Incluir manualmente los archivos necesarios de PHPMailer
require_once $PHPMailerPath . 'Exception.php';
require_once $PHPMailerPath . 'PHPMailer.php';
require_once $PHPMailerPath . 'SMTP.php';

// Importar las clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Verificar que se envíe el formulario por método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger y limpiar los datos del formulario
    $nombre   = isset($_POST['nombre']) ? strip_tags(trim($_POST['nombre'])) : '';
    $apellido = isset($_POST['apellido']) ? strip_tags(trim($_POST['apellido'])) : '';
    $email    = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $mensaje  = isset($_POST['mensaje']) ? strip_tags(trim($_POST['mensaje'])) : '';
    
    $name = $nombre . ($apellido ? ' ' . $apellido : '');
    $subject = "Nuevo mensaje de contacto: " . $nombre;

    // Crear una instancia de PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'mail.cipbyte.io';                          // Servidor SMTP
        $mail->SMTPAuth   = true;                                       // Habilitar autenticación SMTP
        $mail->Username   = 'consultas@cipbyte.io';                     // Usuario SMTP
        $mail->Password   = '#gQbs4zz5O6lNSb6';                         // Contraseña SMTP
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;                // Encriptación SSL/TLS para el puerto 465
        $mail->Port       = 465;                                        // Puerto SMTP

        // Configurar el remitente y destinatario
        $mail->setFrom('consultas@cipbyte.io', 'Cipbyte Contacto');
        $mail->addAddress('consultas@cipbyte.io');                      // El correo llega aquí

        // Aplicar Reply-To para que al responder se le envíe al usuario
        $mail->addReplyTo($email, $name);

        // Configurar el contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<p><strong>Nombre:</strong> {$name}</p>
                          <p><strong>Email:</strong> {$email}</p>
                          <p><strong>Mensaje:</strong><br>{$mensaje}</p>";
        $mail->AltBody = "Nombre: {$name}\nEmail: {$email}\nMensaje:\n{$mensaje}";

        // Enviar el correo
        $mail->send();

        // Responder con "OK" (esto es útil si usas AJAX en el front-end)
        echo "OK";
    } catch (Exception $e) {
        // En caso de error, se muestra el mensaje de error
        echo "Error al enviar el mensaje: " . $mail->ErrorInfo;
    }
} else {
    echo "Acceso no autorizado.";
}
