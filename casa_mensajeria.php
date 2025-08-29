<?php
session_start();
$correoActivo = $_SESSION['correoActivo'];

if (empty($correoActivo)) {
    header("Location: index.php");
    exit;
}

// Verificar si 'codigoNana' está presente en POST y asignarlo a la sesión
if (isset($_POST['codigoNana'])) {
    $_SESSION['codigoActivo'] = $_POST['codigoNana'];
}

// Establecer la variable de código activo desde la sesión
$codigoActivo = $_SESSION['codigoActivo'];

include("db.php");
$sql = "SELECT * FROM etna_bd_usuarios";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {

    if ($correoActivo == $columna['correo']) {
        $codigo = $columna['codigo'];
        $nombre = $columna['nombre'];
    }

    if ($codigoActivo == $columna['codigo']) {
        $nombreNana = $columna['nombre'];
    }
}


?>
<script>
    window.onload = function () {
        const chatContainer = document.getElementById('chat-container');
        chatContainer.scrollTop = chatContainer.scrollHeight; // Desplaza hacia la parte inferior del contenedor
    };
</script>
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
    <title>ETNA | Dueña(o) de casa</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .mensaje {
            max-width: 100%;
            padding: 10px;
            margin: 5px;
            border-radius: 10px;
            clear: both;
        }

        .derecha {
            background-color: #DCF8C6;
            /* Color para el mensaje del usuario */
            float: right;
            text-align: right;
        }

        .izquierda {
            background-color: #E6EAF1;
            /* Color para el mensaje recibido */
            float: left;
            text-align: left;
        }

        .profile-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 20px auto;
            /* Centrado */
        }

        .profile-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .profile-icon {
            width: 40px;
            /* Tamaño del icono */
            height: 40px;
            margin-right: 10px;
            /* Espacio entre el icono y el texto */
            border-radius: 50%;
            object-fit: cover;
            /* Ajusta la imagen para que quede bien dentro del contenedor */
        }

        .profile-name {
            font-size: 18px;
            font-weight: 500;
            color: #333;
        }

        .profile-name span {
            color: #555;
            /* Un color más suave para el nombre */
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php"><img src="images/etna.png" alt="Logo etna" /></a>
            </div>
            <ul>
                <li><?php echo htmlspecialchars($nombre); ?></li>
                <li><a href="casa_perfil.php">&#128100;</a></li>
                <li><a href="casa.php">&#128203;</a></li>
                <li><a href="casa_coincidencias.php">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="profile-card">
                <div class="profile-item">
                    <p class="profile-name">&#128590;&nbsp;Dueña(o) de casa: <span><?php echo $nombre ?></span></p>
                </div>
                <div class="profile-item">
                    <p class="profile-name">&#129464;&nbsp;Empleada doméstica:
                        <span><?php echo htmlspecialchars($nombreNana); ?></span>
                    </p>
                </div>
            </div>

            <h1>Mensajería</h1>
            <form id="formMensaje" action="casa_enviar_mensaje.php" method="POST">
                <input type="hidden" name="codigo_nana" value="<?php echo $codigoActivo ?>">
                <textarea name="mensaje" placeholder="Escribe tu mensaje"></textarea>
                <button type="submit">Enviar</button>
            </form>
        </div>
        <br>
        <div class="container">
            <h1>Chat</h1>
            <div id="chat-container"
                style="overflow-x: auto; overflow-y: auto; height: 200px; border: 1px solid #000; border-radius: 10px;">
                <table style="width: 100%; height: 100%">
                    <?php

                    include("db.php");

                    $sql = "SELECT * FROM etna_bd_mensajes";
                    $resultado = mysqli_query($conexion, $sql);
                    while ($columna = mysqli_fetch_array($resultado)) {
                        ?>
                        <tr>
                            <td style="width: 100%;">
                                <?php
                                if ($columna['emisor'] == $columna['codigo_casa'] && $columna['codigo_casa'] == $codigo && $columna['codigo_nana'] == $codigoActivo) {
                                    // Mensaje enviado por el usuario, alineado a la derecha
                                    ?>
                                    <div class="mensaje derecha">
                                        <?php echo $columna['mensaje']; ?><br>
                                        <span style="font-size: 8px"><?php echo $columna['fecha']; ?></span>
                                    </div>
                                <?php } else if ($columna['emisor'] == $columna['codigo_nana'] && $columna['codigo_casa'] == $codigo && $columna['codigo_nana'] == $codigoActivo) {
                                    // Mensaje recibido, alineado a la izquierda
                                    ?>
                                        <div class="mensaje izquierda">
                                        <?php echo $columna['mensaje']; ?><br>
                                            <span style="font-size: 8px"><?php echo $columna['fecha']; ?></span>
                                        </div>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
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
        document.getElementById("currentYear").textContent = new Date().getFullYear();
    </script>
</body>

</html>