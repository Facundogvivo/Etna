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
        $nombre = $columna['nombre'];
    }
}
$codigoActivo = $_POST['codigoCasa'];

// Consulta para obtener los datos de la nana basada en el código
$sql = "SELECT * FROM etna_bd_usuarios WHERE codigo = '$codigoActivo'";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    // Obtener los detalles de la nana
    $casa = mysqli_fetch_assoc($resultado);
} else {
    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('No se encontró la empleada doméstica'); window.location='nana_coincidencias.php' 
            </script>
        </body>
    </html>";
    exit();
}
// Consulta para obtener los datos de la nana basada en el código
$sql1 = "SELECT * FROM etna_bd_solicitud_casa WHERE codigo = '$codigoActivo'";
$resultado1 = mysqli_query($conexion, $sql1);

if ($resultado1 && mysqli_num_rows($resultado1) > 0) {
    // Obtener los detalles de la nana
    $casaSolicitud = mysqli_fetch_assoc($resultado1);
} else {
    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('No se encontró la empleada doméstica'); window.location='nana_coincidencias.php' 
            </script>
        </body>
    </html>";
    exit();
}
if (htmlspecialchars($casaSolicitud['argentina']) == "Si") {
    $pais = "Argentina";
}
if (htmlspecialchars($casaSolicitud['bolivia']) == "Si") {
    $pais = "Bolivia";
}
if (htmlspecialchars($casaSolicitud['brasil']) == "Si") {
    $pais = "Brasil";
}
if (htmlspecialchars($casaSolicitud['colombia']) == "Si") {
    $pais = "Colombia";
}
if (htmlspecialchars($casaSolicitud['ecuador']) == "Si") {
    $pais = "Ecuador";
}
if (htmlspecialchars($casaSolicitud['paraguay']) == "Si") {
    $pais = "Paraguay";
}
if (htmlspecialchars($casaSolicitud['peru']) == "Si") {
    $pais = "Perú";
}
if (htmlspecialchars($casaSolicitud['uruguay']) == "Si") {
    $pais = "Uruguay";
}
if (htmlspecialchars($casaSolicitud['venezuela']) == "Si") {
    $pais = "Venezuela";
}
if (htmlspecialchars($casaSolicitud['otroPais']) == "Si") {
    $pais = htmlspecialchars($casaSolicitud['otroPais']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-78FDN45W6E"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-78FDN45W6E');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Shortcut Icon" type="image/x-icon" href="images/etna.ico" />
    <title>ETNA | Empleada doméstica</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .nana-details {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }

        .nana-details div {
            flex: 0 0 48%;
            box-sizing: border-box;
        }

        .nana-details hr {
            flex: 0 0 100%;
            box-sizing: border-box;
        }

        .nana-details p {
            margin: 0 0 10px;
            padding: 8px;
            background-color: #f1f1f1;
            border-radius: 5px;
        }

        .nana-details p strong {
            display: inline-block;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .nana-details div {
                flex: 0 0 100%;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php"><img src="images/etna.png" alt="Logo ETNA" /></a>
            </div>
            <ul>
                <li><?php echo htmlspecialchars($nombre); ?></li>
                <li><a href="nana_perfil.php">&#128100;</a></li>
                <li><a href="nana.php">&#128203;</a></li>
                <li><a href="nana_coincidencias.php">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="container">
            <div class="nana-details">
                <div>
                    <?php
                    $foto = $casa['fotos'];
                    if (!empty($foto)) { ?>
                        <img src="<?php echo $foto; ?>" alt="Foto de Casa"
                            style="width: 50%; height: auto; box-shadow: 5px 5px 3px #000; border-radius: 10px; margin: 0 auto; text-align: center;">
                    <?php } ?>
                </div>
                <div>
                    <p><strong>Nombre:</strong> <span
                            style="float: right"><?php echo htmlspecialchars($casa['nombre']); ?></span></p>
                    <p><strong>Correo:</strong> <span
                            style="float: right"><?php echo htmlspecialchars($casa['correo']); ?></span></p>
                </div>

            </div>
        </div>
    </main>
    <?php

    $sqlCasa = "SELECT * FROM etna_bd_solicitud_casa WHERE codigo = '$codigoActivo'";
    $resultadoCasa = mysqli_query($conexion, $sqlCasa);

    $solicitud = 1;

    while ($casaSolicitud = mysqli_fetch_array($resultadoCasa)) {

        ?>

        <main>
            <div class="container">
                <h1> Solicitud n° <?php echo $solicitud; ?></h1>
                <div class="nana-details">
                    <div>
                        <p><strong>Edad:</strong> <span
                                style="float: right"><?php echo "de " . htmlspecialchars($casaSolicitud['edadMin']) . " a " . htmlspecialchars($casaSolicitud['edadMax']); ?></span>
                        </p>
                    </div>
                    <div>
                        <p><strong>Sueldo:</strong> <span
                                style="float: right"><?php echo "de $" . htmlspecialchars($casaSolicitud['precioMin']) . " a $" . htmlspecialchars($casaSolicitud['precioMax']); ?></span>
                        </p>
                    </div>
                    <div>
                        <p><strong>Comuna:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['comuna']); ?></span></p>
                    </div>
                    <hr>
                    <div>
                        <p><strong>Trabajo:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['trabajo']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Lunes:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['lun']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Martes:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['mar']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Miercoles:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['mie']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Jueves:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['jue']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Viernes:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['vie']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Sabado:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['sab']); ?></span></p>
                    </div>
                    <div>
                        <p><strong>Domingo:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['dom']); ?></span></p>
                    </div>
                    <hr>
                    <div>
                        <p><strong>Cuidado de niños:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['ninos']); ?></span>
                        </p>
                        <p><strong>Cuidado de adulto
                                mayor:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['adulto_mayor']); ?></span>
                        </p>
                        <p><strong>Cuidado de mascotas:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['mascotas']); ?>
                            </span></p>
                    </div>
                    <div>
                        <p><strong>Cocinar:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['cocinar']); ?></span></p>
                        <p><strong>Planchar:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['planchar']); ?></span></p>
                        <p><strong>Hacer aseo:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['aseo']); ?></span></p>
                    </div>
                    <hr>
                    <div>
                        <p><strong>Nacionalidad:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['nacionalidad']); ?></span>
                        </p>
                        <p><strong>Documentos:</strong> <span
                                style="float: right"><?php echo htmlspecialchars($casaSolicitud['documentos']); ?></span>
                        </p>
                        <p><strong>País:</strong> <span style="float: right"><?php echo $pais; ?></span>
                        </p>
                    </div>
                    <hr>
                </div>
        </main>
        <?php
        $solicitud = $solicitud + 1;
    }
    ?>
    <footer>
        <div style="text-align: center; padding: 10px; background-color: #f1f1f1;">
            <p>&copy; <span id="currentYear"></span> Facundo Gonzalez Vivo.
                <br>Todos los derechos reservados.
            </p>
            <p>Diseñado y programado por
                <br><a href="http://www.facundogonzalezvivo.cl" target="_blank">Facundo Gonzalez Vivo</a>
                <br><img src="images/facundo.jpg" alt="Logo Facudno Gonzalez Vivo"
                    style="width: 30px; border-radius: 5px;" />
            </p>
        </div>
    </footer>

    <script>
        document.getElementById("currentYear").textContent = new Date().getFullYear();
    </script>
</body>

</html>