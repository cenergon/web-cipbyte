<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $whatsapp = isset($_POST["whatsapp"]) ? trim($_POST["whatsapp"]) : "";

    $email_valido = !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL);
    
    // Normalizar WhatsApp: solo números
    $whatsapp_limpio = preg_replace('/[^0-9]/', '', $whatsapp);
    $whatsapp_valido = !empty($whatsapp_limpio) && strlen($whatsapp_limpio) >= 8 && strlen($whatsapp_limpio) <= 15;

    if ($email_valido || $whatsapp_valido) {
        $archivo = "emails_suscripciones.txt";
        
        // Construir la línea a guardar
        $partes = [];
        if ($email_valido) $partes[] = "EMAIL: " . $email;
        if ($whatsapp_valido) $partes[] = "WHATSAPP: " . $whatsapp_limpio;
        $partes[] = "FECHA: " . date("Y-m-d H:i:s");
        
        $nueva_linea = implode(" | ", $partes) . PHP_EOL;

        // Evitar duplicados (verificar si el email o whatsapp ya existen en el archivo)
        $existe = false;
        if (file_exists($archivo)) {
            $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $linea) {
                if ($email_valido && strpos($linea, "EMAIL: " . $email) !== false) {
                    $existe = true;
                    break;
                }
                if ($whatsapp_valido && strpos($linea, "WHATSAPP: " . $whatsapp_limpio) !== false) {
                    $existe = true;
                    break;
                }
            }
        }

        if (!$existe) {
            file_put_contents($archivo, $nueva_linea, FILE_APPEND | LOCK_EX);
            echo "Datos guardados correctamente.";
        } else {
            echo "El contacto ya se encuentra registrado.";
        }
    } else {
        echo "Debe ingresar al menos un dato válido (Email o WhatsApp).";
    }
} else {
    echo "Método no permitido.";
}
?>
