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
    <title>ETNA | Registrarse</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script>
        function mostrarPalabra(palabra) {
            const miOracion = document.getElementById(palabra).value.toLowerCase();
            const palabras = miOracion.split(" ");
            for (let i = 0; i < palabras.length; i++) {
                palabras[i] = palabras[i][0].toUpperCase() + palabras[i].substr(1);
            }
            document.getElementById(palabra).value = palabras.join(" ");
        }
        function minusculaPalabra(palabra) {
            const miOracion = document.getElementById(palabra).value.toLowerCase();
            document.getElementById(palabra).value = miOracion;
        }
    </script>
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
            <h1>Crea tu cuenta</h1>
            <form method="POST" action="register_action.php">
                <h2>Registro</h2>
                <input type="text" name="txt_nombre" id="txt_nombre" placeholder="Nombre Completo" required
                    onchange="mostrarPalabra('txt_nombre');">
                <input type="email" name="txt_correo" id="txt_correo" placeholder="Correo Electrónico" required
                    onchange="minusculaPalabra('txt_correo');">
                <input type="password" name="txt_password" id="txt_password" placeholder="Contraseña" required>
                <input type="password" name="txt_confirm_password" id="txt_confirm_password"
                    placeholder="Confirmar Contraseña" required>

                <label for="txt_tipo_usuario">Soy:</label>
                <select name="txt_tipo_usuario" id="txt_tipo_usuario" required>
                    <option value="" style="display: none;">Selecciones tipo de ususario</option>
                    <option value="Nana">Empleada doméstica</option>
                    <option value="Casa">Dueña(o) de casa</option>
                </select>

                <button type="submit">Registrarse</button>
                <p>¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a></p>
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