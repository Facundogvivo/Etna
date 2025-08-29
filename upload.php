<?php

session_start();

include 'db.php';

// Tomar los datos del formulario y sanitizarlos
$correoActivo = $_SESSION['correoActivo'];

// Información del archivo
$file_name = $_FILES['txt_subir_archivo']['name'];
$file_tmp = $_FILES['txt_subir_archivo']['tmp_name'];

// Define la ruta de subida
$uploads_dir = 'images/fotos/';
$archivo_ruta = $uploads_dir . basename($file_name);

// Verifica si el archivo se ha subido correctamente
if (move_uploaded_file($file_tmp, $archivo_ruta)) {
    // Query para actualizar la columna 'fotos' en la tabla 'etna_bd_usuarios'
    $sql = "UPDATE etna_bd_usuarios SET fotos = '$archivo_ruta' WHERE correo = '$correoActivo'";

    // Ejecutar la consulta
    if (mysqli_query($conn, $sql)) {
        $response['success'] = true;
        $response['image_path'] = $archivo_ruta; // Añadir la ruta de la imagen a la respuesta
    } else {
        $response['error'] = "Error al actualizar los datos: " . mysqli_error($conn);
    }
} else {
    $response['error'] = "Error al subir el archivo.";
}

// Devolver la respuesta como JSON
echo json_encode($response);
