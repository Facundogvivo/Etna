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
        } elseif ($columna['tipo'] === "Nana") {
            $tipo = "Empleada doméstica";
        } else {
            $tipo = "Administrador";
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
    <title>ETNA | Facundo Gonzalez Vivo</title>
    <link rel="stylesheet" href="css/estilos.css">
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
                <li><a href="etna.php" class="active">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="container">
            <h1>Nanas</h1>
            <hr>
            <table class="div-table" id="tablas" style="margin: 0 auto">
                <tr class="div-table-row div-table-head">
                    <td class="div-table-cell" style="width: 20%; text-align: center">Foto</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">Nombre</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">Acción</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <hr>
                    </td>
                </tr>
                <?php

                $sqlNanas = "SELECT * FROM etna_bd_usuarios WHERE tipo = 'Nana'";
                $resultadoNanas = mysqli_query($conexion, $sqlNanas);

                while ($columnaNana = mysqli_fetch_array($resultadoNanas)) {
                    $foto = $columnaNana['fotos'];
                    ?>
                    <tr class="div-table-row">
                        <td class="div-table-cell">
                            <?php if (!empty($foto)) { ?>
                                <img src="<?php echo $foto; ?>" alt="Foto de Nana"
                                    style="width: 90%; height: auto; box-shadow: 5px 5px 3px #000; border-radius: 10px; margin: 0 auto; text-align: center;">
                            <?php } ?>
                        </td>
                        <td class="div-table-cell">
                            <?php echo $columnaNana['nombre']; ?>
                        </td>
                        <td class="div-table-cell"
                            style="display: flex; justify-content: center; align-items: center; gap: 10px; height: 100%;">
                            <form action="etna_nana_detalle.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoActivo" value="<?php echo $columnaNana['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#128065;&#65039;</button>
                            </form>
                            <form action="etna_mensajeria.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoNana" value="<?php echo $columnaNana['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#9993;&#65039;</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <hr>
                        </td>
                    </tr>

                <?php } ?>
            </table>
        </div>
    </main>
    <main>
        <div class="container">
            <h1>Dueñas de casa</h1>
            <hr>
            <table class="div-table" id="tablas" style="margin: 0 auto;">
                <tr class="div-table-row div-table-head">
                    <td class="div-table-cell" style="width: 20%; text-align: center">Foto</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">Nombre</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">Acción</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <hr>
                    </td>
                </tr>
                <?php
                // Obtener coincidencias con las nanas
                $sqlCasas = "SELECT * FROM etna_bd_usuarios WHERE tipo = 'Casa'";
                $resultadoCasas = mysqli_query($conexion, $sqlCasas);

                while ($columnaCasa = mysqli_fetch_array($resultadoCasas)) {
                    $foto = $columnaCasa['fotos'];

                    ?>
                    <tr class="div-table-row">
                        <td class="div-table-cell">
                            <?php if (!empty($foto)) { ?>
                                <img src="<?php echo $foto; ?>" alt="Foto de Dueña de casa"
                                    style="width: 90%; height: auto; box-shadow: 5px 5px 3px #000; border-radius: 10px; margin: 0 auto; text-align: center;">
                            <?php } ?>
                        </td>
                        <td class="div-table-cell">
                            <?php echo $columnaCasa['nombre']; ?>
                        </td>
                        <td class="div-table-cell"
                            style="display: flex; justify-content: center; align-items: center; gap: 10px; height: 100%;">
                            <form action="etna_casa_detalle.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoCasa" value="<?php echo $columnaCasa['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#128065;&#65039;</button>
                            </form>
                            <form action="etna_mensajeria.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoCasa" value="<?php echo $columnaCasa['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#9993;&#65039;</button>
                            </form>
                        </td>

                    </tr>
                    <tr>
                        <td colspan="3">
                            <hr>
                        </td>
                    </tr>

                <?php } ?>
            </table>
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