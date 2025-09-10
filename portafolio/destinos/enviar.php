<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    $para = "jonargonza@gmail.com";
    $asunto = "Nuevo mensaje de contacto";
    $contenido = "
    <html>
    <head>
      <title>Nuevo mensaje desde el formulario</title>
    </head>
    <body>
      <h2>Nuevo mensaje de contacto</h2>
      <p><strong>Nombre:</strong> $nombre</p>
      <p><strong>Email:</strong> $email</p>
      <p><strong>Mensaje:</strong><br>$mensaje</p>
    </body>
    </html>
    ";

    $cabeceras  = "MIME-Version: 1.0\r\n";
    $cabeceras .= "Content-type:text/html;charset=UTF-8\r\n";
    $cabeceras .= "From: $nombre <$email>\r\n";

    if (mail($para, $asunto, $contenido, $cabeceras)) {
        echo "✅ Tu mensaje ha sido enviado correctamente.";
    } else {
        echo "❌ Error al enviar el mensaje.";
    }
}
?>
