<?php
include 'db.php';

session_start();

$_SESSION['correoActivo'] = $_POST['txt_correo'];

$correo = $_POST['txt_correo'];
$contrasena = $_POST['txt_contrasena'];

// Consulta para verificar credenciales del usuario
$query = mysqli_query($conn, "SELECT * FROM etna_bd_usuarios WHERE correo = '$correo' AND contrasena='$contrasena'");
$nr = mysqli_num_rows($query);

if ($nr == 1) {
    while ($usuarios = mysqli_fetch_array($query)) {
        $nombre = $usuarios['nombre'];
        $correo = $usuarios['correo'];
        $tipo = $usuarios['tipo'];
        $codigo = $usuarios['codigo'];
        $foto = $usuarios['fotos']; // Asumiendo que "fotos" es la columna que almacena la foto

        if ($tipo === 'Nana') {
            // Verificar si la nana tiene una solicitud
            $solicitudQuery = mysqli_query($conn, "SELECT * FROM etna_bd_solicitud_nana WHERE codigo = '$codigo'");
            $tieneSolicitud = mysqli_num_rows($solicitudQuery) > 0;

            // Redirección según los datos de la foto y solicitud
            if (empty($foto)) {
                echo "<script>window.location='nana_perfil.php';</script>";
            } elseif (!$tieneSolicitud) {
                echo "<script>window.location='nana.php';</script>";
            } else {
                echo "<script>window.location='nana_coincidencias.php';</script>";
            }
        } elseif ($tipo === 'Casa') {
            // Verificar si la casa tiene una solicitud
            $solicitudQuery = mysqli_query($conn, "SELECT * FROM etna_bd_solicitud_casa WHERE codigo = '$codigo'");
            $tieneSolicitud = mysqli_num_rows($solicitudQuery) > 0;

            // Redirección según los datos de la foto y solicitud
            if (empty($foto)) {
                echo "<script>window.location='casa_perfil.php';</script>";
            } elseif (!$tieneSolicitud) {
                echo "<script>window.location='casa.php';</script>";
            } else {
                echo "<script>window.location='casa_coincidencias.php';</script>";
            }
        } elseif ($tipo === 'Etna') {
            // Verificar si la casa tiene una solicitud
            echo "<script>window.location='etna.php';</script>";

        } else {
            echo "<script>alert('Algo salio mal');</script>";
        }
    }
} else {
    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script> alert('Correo o contraseña incorrectos'); window.location='index.php' </script>
        </body>
    </html>";
}