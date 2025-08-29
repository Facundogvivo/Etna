<?php
session_start();
$correoActivo = $_SESSION['correoActivo'];
$codigoActivo = $_SESSION['codigoActivo'];

include("db.php");
$sql = "SELECT * FROM etna_bd_usuarios";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {

    if ($correoActivo == $columna['correo']) {
        $codigo = $columna['codigo'];
        $nombre = $columna['nombre'];
    }
}

$codigo_nana = $_POST['codigo_nana'];

$sql1 = "SELECT * FROM etna_bd_usuarios";
$resultado1 = mysqli_query($conexion, $sql1);
while ($columna1 = mysqli_fetch_array($resultado1)) {

    if ($codigo_nana == $columna1['codigo']) {
        $email = $columna1['correo'];
        $nombre = $columna1['nombre'];
    }
}
$motivo = $_POST['txt_tipo_motivo'];
$mensaje = $_POST['mensaje'];
$fechaHoraActual = new DateTime();
$fechaHoraActual = $fechaHoraActual->format('d-m-Y H:i:s');


if (mysqli_query($conn, $sql)) {

    if ($motivo == 'Nombre completo') {
        $message = "
            <html>
                <head>
                    <meta charset='utf-8' />
                </head>
                <body style='margin: 0; padding: 0;'>
                    <table role='presentation' style='width: 100%; background-color: #f0f2f5; margin: 0; padding: 0;'>
                        <tr>
                            <td style='padding: 20px;'>
                                <table role='presentation' style='max-width: 500px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);'>
                                    <tr>
                                        <td style='font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;'>
                                            <p>Hola $nombre:</p>
    
                                            <p>Esperamos que estés disfrutando de nuestra plataforma. Para ofrecerte un mejor servicio y asegurarnos de que toda tu información esté completa, te pedimos que rellenes tu nombre completo en tu perfil. Esta información es importante para personalizar tu experiencia y mantener nuestros registros actualizados.</p>
    
                                            <p>Gracias por tu colaboración y si tienes alguna duda, no dudes en contactarnos.</p>
    
                                            <p>Saludos cordiales,</p>
                                            <p>Etna</p>
                                            <p><a href='https://www.encuentratunanaahora.cl' target='_blank' style='color: #007bff; text-decoration: none; font-weight: bold;'>https://www.encuentratunanaahora.cl</a></p>
                                            <img src='https://www.encuentratunanaahora.cl/images/etna.png' alt='Firma' style='width: 70px; height: auto;' />
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>";
    } elseif ($motivo == 'Foto') {
        $message = "
            <html>
                <head>
                    <meta charset='utf-8' />
                </head>
                <body style='margin: 0; padding: 0;'>
                    <table role='presentation' style='width: 100%; background-color: #f0f2f5; margin: 0; padding: 0;'>
                        <tr>
                            <td style='padding: 20px;'>
                                <table role='presentation' style='max-width: 500px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);'>
                                    <tr>
                                        <td style='font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;'>
                                            <p>Hola $nombre:</p>

                                            <p>Esperamos que estés disfrutando de nuestra plataforma. Nos hemos dado cuenta de que aún no has subido una foto de perfil. Tener una foto ayuda a personalizar tu cuenta y facilita la identificación en la comunidad.</p>

                                            <p>Cuando tengas un momento, por favor sube una imagen tuya para completar tu perfil. ¡Nos encantaría poder verte!</p>

                                            <p>Gracias por tu tiempo y colaboración. Si necesitas ayuda para subir la foto, no dudes en contactarnos.</p>

                                            <p>Saludos cordiales,</p>
                                            <p>Etna</p>
                                            <p><a href='https://www.encuentratunanaahora.cl' target='_blank' style='color: #007bff; text-decoration: none; font-weight: bold;'>https://www.encuentratunanaahora.cl</a></p>
                                            <img src='https://www.encuentratunanaahora.cl/images/etna.png' alt='Firma' style='width: 70px; height: auto;' />
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>";
    } elseif ($motivo == 'Solicitud') {
        $message = "
            <html>
                <head>
                    <meta charset='utf-8' />
                </head>
                <body style='margin: 0; padding: 0;'>
                    <table role='presentation' style='width: 100%; background-color: #f0f2f5; margin: 0; padding: 0;'>
                        <tr>
                            <td style='padding: 20px;'>
                                <table role='presentation' style='max-width: 500px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);'>
                                    <tr>
                                        <td style='font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;'>
                                            <p>Hola $nombre:</p>

                                            <p>Esperamos que estés bien. Nos hemos dado cuenta de que aún no has completado tu solicitud. Esto es importante para acceder a todos los beneficios de la plataforma.</p>

                                            <p>Cuando tengas un momento, por favor completa la solicitud para que podamos seguir adelante. Si necesitas asistencia o tienes alguna pregunta, estamos aquí para ayudarte.</p>

                                            <p>Gracias por tu atención y colaboración.</p>

                                            <p>Saludos cordiales,</p>
                                            <p>Etna</p>
                                            <p><a href='https://www.encuentratunanaahora.cl' target='_blank' style='color: #007bff; text-decoration: none; font-weight: bold;'>https://www.encuentratunanaahora.cl</a></p>
                                            <img src='https://www.encuentratunanaahora.cl/images/etna.png' alt='Firma' style='width: 70px; height: auto;' />
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>";
    }

    // Enviar correo de confirmación
    $to = $email . ', contacto@encuentratunanaahora.cl'; // Cambia 'otheremail@example.com' por la otra dirección de correo
    $subject = "Motivo: " . $motivo;



    // Para enviar un correo HTML, debes establecer las cabeceras Content-type
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";

    // Cabeceras adicionales
    $headers .= 'From: contacto@encuentratunanaahora.cl' . "\r\n"; // Cambia 'info@yourdomain.com' por tu dirección de correo

    // Enviar correo
    mail($to, $subject, $message, $headers);
    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('Correo enviado con éxito'); window.location='etna.php' 
            </script>
        </body>
    </html>";
}