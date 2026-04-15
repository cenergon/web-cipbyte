<?php
// Configuración básica. Cambiá este correo por el destino real.
$destino = 'hello@cipbyte.io';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.html#contacto');
  exit;
}

function limpiar($valor) {
  return trim(strip_tags($valor ?? ''));
}

$nombre = limpiar($_POST['nombre'] ?? '');
$apellido = limpiar($_POST['apellido'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$mensaje = limpiar($_POST['mensaje'] ?? '');

if ($nombre === '' || $email === '' || $mensaje === '') {
  echo '<!DOCTYPE html><html lang="es"><meta charset="utf-8"><body style="font-family:Arial;padding:40px">Faltan campos obligatorios. <a href="index.html#contacto">Volver</a></body></html>';
  exit;
}

$asunto = 'Nuevo mensaje desde el sitio web';
$cuerpo = "Nombre: $nombre $apellido\n";
$cuerpo .= "Email: $email\n\n";
$cuerpo .= "Mensaje:\n$mensaje\n";

$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$enviado = @mail($destino, $asunto, $cuerpo, $headers);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mensaje enviado</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 40px; background:#f8f5f1; color:#222; }
    .box { max-width: 640px; margin: 0 auto; background:#fff; padding:32px; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,.08); }
    a { color:#f47c00; text-decoration:none; font-weight:bold; }
  </style>
</head>
<body>
  <div class="box">
    <?php if ($enviado): ?>
      <h1>¡Mensaje enviado!</h1>
      <p>Gracias por contactarte. Tu consulta fue enviada correctamente.</p>
    <?php else: ?>
      <h1>No se pudo enviar el mensaje</h1>
      <p>Revisá la configuración de correo del servidor o cambiá el envío por SMTP/API.</p>
    <?php endif; ?>
    <p><a href="index.html">Volver al sitio</a></p>
  </div>
</body>
</html>
