<?php
session_start();

include 'db.php'; // Asegúrate de tener un archivo para la conexión a la base de datos
include 'codigo.php';
$codigo = $_SESSION['codigoActivo'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir y sanitizar los datos del formulario
    $nombre = mysqli_real_escape_string($conn, $_POST['txt_nombre']);
    $correo = mysqli_real_escape_string($conn, $_POST['txt_correo']);
    $password = mysqli_real_escape_string($conn, $_POST['txt_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['txt_confirm_password']);
    $tipo_usuario = mysqli_real_escape_string($conn, $_POST['txt_tipo_usuario']);

    // Verificar que las contraseñas coincidan
    if ($password !== $confirm_password) {
        echo "<!DOCTYPE html>
        <html lang='es'>
            <head>
                <meta charset='utf-8' />
            </head>
            <body>
                <script> alert('Las contraseñas no coinciden.'); window.location='register.php' </script>
            </body>
        </html>";
        exit;
    }


    // Verificar si el usuario ya está registrado
    $check_user_query = "SELECT * FROM etna_bd_usuarios WHERE correo='$correo' LIMIT 1";
    $result = mysqli_query($conn, $check_user_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($user['correo'] === $correo) {
            echo "<!DOCTYPE html>
            <html lang='es'>
                <head>
                    <meta charset='utf-8' />
                </head>
                <body>
                    <script> alert('$correo, este correo ya está registrado.'); window.location='register.php' </script>
                </body>
            </html>";
        }
        exit;
    }

    // Insertar el nuevo usuario en la base de datos
    $query = "INSERT INTO etna_bd_usuarios (codigo, nombre, correo, contrasena, tipo) 
              VALUES ('$codigo', '$nombre', '$correo', '$password', '$tipo_usuario')";

    if (mysqli_query($conn, $query)) {
        echo "<!DOCTYPE html>
        <html lang='es'>
            <head>
                <meta charset='utf-8' />
            </head>
            <body>
                <script> alert('Usuario registrado con exito: $nombre '); window.location='index.php' </script>
            </body>
        </html>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script> alert('Método de solicitud no permitido.'); window.location='index.php' </script>
        </body>
    </html>";
}