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
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="Shortcut Icon" type="image/x-icon" href="images/etna.ico" />
    <title>ETNA</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script>
        function minusculaPalabra(palabra) {
            const miOracion = document.getElementById(palabra).value.toLowerCase();
            document.getElementById(palabra).value = miOracion;
        }
    </script>
    <style>
        .button-container {
            display: flex;
            /* Usar Flexbox para alinear los botones */
            justify-content: center;
            /* Centrar los botones en el contenedor */
        }

        .tab-button {
            flex: 1;
            /* Hacer que cada botón tome el mismo ancho */
            max-width: 33.33%;
            /* Limitar el ancho máximo a un tercio */
            margin: 5px;
            /* Espaciado entre botones */
            padding: 10px;
            /* Espaciado interno del botón */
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
                <li></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="container">
            <div class="button-container">
                <button type="submit" class="tab-button" alt="Perfil">&#128100;</button>
                <button type="submit" class="tab-button" alt="Solicitud">&#128203;</button>
                <button type="submit" class="tab-button" alt="Coincidencias">&#10004;&#65039;</button>
            </div>
        </div>
    </main>
    <main>
        <div class="container">
            <h1>Bienvenidos a<br><img src="images/etna1.png" alt="Logo ETNA" style="width: 25%;" /></h1>
            <form method="POST" action="login.php">
                <h2>Iniciar Sesión</h2>
                <input type="text" name="txt_correo" id="txt_correo" placeholder="Correo" required
                    onchange="minusculaPalabra('txt_correo');">
                <input type="password" name="txt_contrasena" id="txt_contrasena" placeholder="Contraseña" required>
                <button type="submit">Iniciar Sesión</button>
                <p>¿No tienes una cuenta? <a href="register.php">Regístrate aquí</a></p>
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