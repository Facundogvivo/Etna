<?php

session_start();

include 'db.php';

// Tomar los datos del formulario y sanitizarlos
$correoActivo = $_SESSION['correoActivo'];

$sql = "SELECT * FROM etna_bd_usuarios";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {

    if ($correoActivo == $columna['correo']) {
        $codigo = $columna['codigo'];
        $nombre = $columna['nombre'];
    }
}
$edad = $_POST['txt_edad'];
$precio = $_POST['txt_precio'];
$comuna = implode(', ', $_POST['comuna']);
$trabajo = $_POST['trabajo'];
$lun = $_POST['lunes'];
$mar = $_POST['martes'];
$mie = $_POST['miercoles'];
$jue = $_POST['jueves'];
$vie = $_POST['viernes'];
$sab = $_POST['sabado'];
$dom = $_POST['domingo'];
$ninos = $_POST['ninos'];
$adulto_mayor = $_POST['adulto_mayor'];
$mascotas = $_POST['mascotas'];
$cocinar = $_POST['cocinar'];
$planchar = $_POST['planchar'];
$aseo = $_POST['aseo'];
$nacionalidad = $_POST['nacionalidad'];
$documentos = $_POST['documentos'];
$argentina = $_POST['argentina'];
$bolivia = $_POST['bolivia'];
$brasil = $_POST['brasil'];
$colombia = $_POST['colombia'];
$ecuador = $_POST['ecuador'];
$paraguay = $_POST['paraguay'];
$peru = $_POST['peru'];
$uruguay = $_POST['uruguay'];
$venezuela = $_POST['venezuela'];
$otroPais = $_POST['otroPais'];
$experiencia = $_POST['experiencia'];
$ref_telefono = $_POST['txt_ref_telefono'];
$ref_nombre = $_POST['txt_ref_nombre'];

// Crear la consulta SQL para insertar los datos en la base de datos
$sql = "INSERT INTO etna_bd_solicitud_nana (
         codigo, edad, precio, comuna, trabajo, ninos, adulto_mayor, mascotas, cocinar, planchar, aseo, nacionalidad, documentos, experiencia, lun, mar, mie, jue, vie, sab, dom, argentina, bolivia, brasil, colombia, ecuador, paraguay, peru, uruguay, venezuela, otroPais, ref_telefono, ref_nombre
    ) VALUES (
        '$codigo', '$edad', '$precio', '$comuna','$trabajo', '$ninos','$adulto_mayor', '$mascotas', '$cocinar', '$planchar', '$aseo', '$nacionalidad', '$documentos', '$experiencia', '$lun', '$mar', '$mie', '$jue', '$vie', '$sab', '$dom', '$argentina', '$bolivia', '$brasil', '$colombia', '$ecuador', '$paraguay', '$peru', '$uruguay', '$venezuela', '$otroPais', '$ref_telefono', '$ref_nombre'
    )";

// Ejecutar la consulta y verificar si se insertó correctamente
if (mysqli_query($conn, $sql)) {

    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('Solicitud registrada con éxito de $nombre'); window.location='nana.php' 
            </script>
        </body>
    </html>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Cerrar la conexión
mysqli_close($conn);