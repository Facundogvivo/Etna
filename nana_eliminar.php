<?php
session_start();
$correoActivo = $_SESSION['correoActivo'];

if (empty($correoActivo)) {
    header("Location: index.php");
    exit;
}
include("db.php");
$sql = "SELECT * FROM etna_bd_usuarios";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {

    if ($correoActivo == $columna['correo']) {
        $codigo = $columna['codigo'];
    }
}

// Prepara la consulta SQL para eliminar la fila
$sql = "DELETE FROM etna_bd_solicitud_nana WHERE codigo = $codigo";

// Ejecutar la consulta y verificar si se insertó correctamente
if (mysqli_query($conn, $sql)) {

    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('Solicitud eliminada con éxito'); window.location='nana.php' 
            </script>
        </body>
    </html>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}