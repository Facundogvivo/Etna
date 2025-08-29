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
    $usuario = "Empleada doméstica";
}

// Verificar si 'codigoNana' está presente en POST y asignarlo a la sesión
if (isset($_POST['codigoCasa'])) {
    $_SESSION['codigoActivo'] = $_POST['codigoCasa'];
    $usuario = "Dueña(o) de casa";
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
    <title>ETNA | Etna</title>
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
                <li><?php session_start();
                echo $nombre; ?></li>
                <li><a href="etna.php">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="profile-card">
                <div class="profile-item">
                    <p class="profile-name">&#128590;&nbsp;Administrador: <span><?php echo $nombre ?></span></p>
                </div>
                <div class="profile-item">

                    <p class="profile-name">&#129464;&nbsp;<span><?php echo $usuario ?></span>:
                        <span><?php echo htmlspecialchars($nombreNana); ?></span>
                    </p>
                </div>
            </div>

            <h1>Envío de Correo</h1>
            <form id="formMensaje" action="enviar_mensaje.php" method="POST">

                <label for="txt_tipo_motivo">Motivo:</label>
                <select name="txt_tipo_motivo" id="txt_tipo_motivo" required>
                    <option value="" style="display: none;">Seleccione un motivo</option>
                    <option value="Nombre completo">Nombre completo</option>
                    <option value="Foto">Foto</option>
                    <option value="Solicitud">Solicitud</option>
                </select>

                <input type="hidden" name="codigo_nana" value="<?php echo $codigoActivo ?>">

                <button type="submit">Enviar</button>
            </form>
        </div>
        <br>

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