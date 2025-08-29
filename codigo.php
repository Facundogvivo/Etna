<?php
// Conectar a la base de datos
include('db.php');
function generarCodigoUnico($conexion)
{
    do {
        $codigo = rand(100000, 999999);
        $query = "SELECT COUNT(*) as count FROM etna_bd_usuarios WHERE codigo = '$codigo'";
        $result = mysqli_query($conexion, $query);
        $row = mysqli_fetch_assoc($result);
    } while ($row['count'] > 0);

    return $codigo;
}

$codigo_generado = generarCodigoUnico($conn);
$_SESSION['codigoActivo'] = $codigo_generado;