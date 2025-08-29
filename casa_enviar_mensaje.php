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
$mensaje = $_POST['mensaje'];
$fechaHoraActual = new DateTime();
$fechaHoraActual = $fechaHoraActual->format('d-m-Y H:i:s');

$sql = "INSERT INTO etna_bd_mensajes (codigo_casa, codigo_nana, emisor, mensaje, fecha) VALUES ('$codigo', '$codigo_nana', '$codigo', '$mensaje', '$fechaHoraActual')";

// Ejecutar la consulta y verificar si se insertó correctamente
if (mysqli_query($conn, $sql)) {

    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                window.location='casa_mensajeria.php' 
                alert('Mensaje enviada con éxito'); 
            </script>
        </body>
    </html>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Cerrar la conexión
mysqli_close($conn);