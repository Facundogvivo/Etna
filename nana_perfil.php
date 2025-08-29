<?php
session_start();
$correoActivo = $_SESSION['correoActivo'];

if ($correoActivo == null || $correoActivo == "") {
    header("Location: index.php");
}

include("db.php");
$sql = "SELECT * FROM etna_bd_usuarios";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {

    if ($correoActivo == $columna['correo']) {
        $codigo = $columna['codigo'];
        $nombre = $columna['nombre'];
        $foto = $columna['fotos'];
        if ($columna['tipo'] === "Casa") {
            $tipo = "Dueña(o) de casa";
        } else {
            $tipo = "Empleada doméstica";
        }
    }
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
    <title>ETNA | Perfil</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .tabs {
            display: flex;
            margin-bottom: 20px;
        }

        .tab-button {
            padding: 10px;
            cursor: pointer;
            background-color: #f1f1f1;
            border: 1px solid #ccc;
            margin-right: 5px;
        }

        .tab-content.active {
            display: block;
        }

        .tab-content label,
        .tab-content input {
            display: block;
            margin-bottom: 10px;
        }

        /* Estilo del contenedor del toggle switch */
        .toggle-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            /* Espacio entre los interruptores */
            align-items: center;
            /* Centra verticalmente el contenido */
        }

        /* Estilo para el label principal */
        .toggle-label {
            display: flex;
            align-items: center;
            font-size: 16px;
        }

        /* Contenedor para el interruptor y las opciones */
        .toggle-wrapper {
            display: flex;
            align-items: center;
            /* Centra verticalmente el interruptor y las opciones */
            margin-left: 10px;
        }

        /* Estilo para las opciones Sí y No */
        .option {
            font-size: 16px;
            margin: 0 10px;
        }

        /* Estilo para el contenedor del interruptor */
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 14px;
        }

        /* Esconde el checkbox original */
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Estilo del slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        /* El círculo dentro del slider */
        .slider:before {
            position: absolute;
            content: "";
            height: 6px;
            width: 6px;
            border-radius: 50%;
            left: 30px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
        }

        /* Estilo cuando el checkbox está activado */
        input:checked+.slider {
            background-color: #2196F3;
        }

        /* Mueve el círculo a la derecha cuando el checkbox está activado */
        input:checked+.slider:before {
            transform: translateX(-26px);
        }

        .descripcion {
            font-size: 10px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php"><img src="images/etna.png" alt="Logo ETNA" /></a>
            </div>
            <ul>
                <li><?php session_start();
                echo $nombre; ?></li>
                <li><a href="nana_perfil.php" class="active">&#128100;</a></li>
                <li><a href="nana.php">&#128203;</a></li>
                <li><a href="nana_coincidencias.php">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>Perfil</h1>
            <hr>
            <form method="POST" action="">
                <label for="txt_nombre">Código:</label>
                <input type="text" name="txt_nombre" id="txt_nombre" required readonly value="<?php echo $codigo; ?>">
                <label for="txt_nombre">Nombre:</label>
                <input type="text" name="txt_nombre" id="txt_nombre" required readonly value="<?php echo $nombre; ?>">
                <label for="txt_correo">Correo:</label>
                <input type="email" name="txt_correo" id="txt_correo" required value="<?php echo $correoActivo; ?>">
                <label for="tipo_usuario">Soy:</label>
                <input type="text" name="tipo_usuario" id="tipo_usuario" required value="<?php echo $tipo; ?>">
                <h2>Subir Foto</h2>
                <table style="width: 100%; table-layout: fixed;">
                    <tr>
                        <td style="width: 50%; vertical-align: top;"><!-- Subir fotos -->
                            <div id="tab7" class="tab-content">
                                <form id="uploadForm" enctype="multipart/form-data">
                                    <div class="col-xs-12 col-sm-4">
                                        <div class="group-material">
                                            <input type="file" id="txt_subir_archivo" name="txt_subir_archivo" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12">
                                        <p class="text-center">
                                            <button type="button" class="btn btn-primary" id="uploadButton">
                                                &#128228;&nbsp;&nbsp; Subir
                                            </button>
                                        </p>
                                    </div>

                                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                    <script>
                                        // Manejar la subida de la imagen al hacer clic en el botón de subir
                                        $('#uploadButton').on('click', function () {
                                            var fileInput = document.getElementById('txt_subir_archivo');

                                            if (fileInput.files.length === 0) {
                                                alert('Por favor, selecciona un archivo.');
                                                return;
                                            }

                                            var formData = new FormData();
                                            formData.append('txt_subir_archivo', fileInput.files[0]);

                                            $.ajax({
                                                url: 'upload.php', // URL del archivo PHP que maneja la subida
                                                type: 'POST',
                                                data: formData,
                                                contentType: false,
                                                processData: false,
                                                success: function (response) {
                                                    var jsonResponse = JSON.parse(response);
                                                    if (jsonResponse.success) {
                                                        mostrarImagenSubida(jsonResponse.image_path);
                                                    } else {
                                                        alert('Error al subir la imagen.');
                                                    }
                                                },
                                                error: function () {
                                                    alert('Ocurrió un error al intentar subir el archivo.');
                                                }
                                            });
                                        });

                                        // Función para mostrar la imagen subida en el contenedor
                                        function mostrarImagenSubida(imagePath) {
                                            var img = document.createElement('img');
                                            img.src = imagePath;
                                            img.alt = 'Imagen subida';
                                            img.className = 'img-thumbnail'; // Añadir clases de Bootstrap para el estilo
                                            img.style.maxWidth = '100px'; // Ajustar el tamaño según sea necesario
                                            img.style.margin = '5px';
                                            // Insertar la imagen en el contenedor deseado
                                            document.getElementById('uploadedImage').appendChild(img);
                                        }
                                    </script>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <div id="uploadedImage">
                                <?php if (!empty($foto)) { ?>
                                    <img src="<?php echo $foto; ?>" alt="Imagen subida" style="width: 100px">
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                </table>
                <hr>
            </form>

        </div>
    </main>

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
        document.getElementById('currentYear').textContent = new Date().getFullYear();
    </script>

</body>

</html>