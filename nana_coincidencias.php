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


// Obtén los datos del usuario activo y la solicitud de casa en una sola consulta
$sql = "
    SELECT 
        u.codigo, u.nombre, s.*
    FROM 
        etna_bd_usuarios u
    LEFT JOIN 
        etna_bd_solicitud_nana s 
    ON 
        u.codigo = s.codigo
    WHERE 
        u.correo = '$correoActivo'
";

$resultado = mysqli_query($conexion, $sql);
if ($columna = mysqli_fetch_array($resultado)) {
    // Asignación de variables de la solicitud de casa
    $edad = $columna['edad'];
    $precio = $columna['precio'];
    $comuna = $columna['comuna'];
    $trabajo = $columna['trabajo'];
    $lunes = $columna['lun'];
    $martes = $columna['mar'];
    $miercoles = $columna['mie'];
    $jueves = $columna['jue'];
    $viernes = $columna['vie'];
    $sabado = $columna['sab'];
    $domingo = $columna['dom'];
    $ninos = $columna['ninos'];
    $adulto_mayor = $columna['adulto_mayor'];
    $mascotas = $columna['mascotas'];
    $cocinar = $columna['cocinar'];
    $planchar = $columna['planchar'];
    $aseo = $columna['aseo'];
    $nacionalidad = $columna['nacionalidad'];
    $argentina = $columna['argentina'];
    $bolivia = $columna['bolivia'];
    $brasil = $columna['brasil'];
    $colombia = $columna['colombia'];
    $ecuador = $columna['ecuador'];
    $paraguay = $columna['paraguay'];
    $peru = $columna['peru'];
    $uruguay = $columna['uruguay'];
    $venezuela = $columna['venezuela'];
    $documentos = $columna['documentos'];
} else {

    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('Error: No se encontró el usuario o la solicitud.'); window.location='nana_coincidencias.php' 
            </script>
        </body>
    </html>";
    exit;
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
        .percentage80-100 {
            background-color: #f28b82;
        }

        .percentage60-80 {
            background-color: #fbbc04;
        }

        .percentage40-60 {
            background-color: #fff475;
        }

        .percentage20-40 {
            background-color: #ccff90;
        }

        .percentage0-20 {
            background-color: #a7ffeb;
        }

        .legend {
            list-style-type: none;
            padding: 0;
            display: flex;
            gap: 10px;
        }

        .legend-item {
            display: inline;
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
                <li><a href="nana_coincidencias.php" class="active">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">

            <h1>Mi Solicitud</h1>
            <hr>
            <form action="nana_detalle2.php" method="post" style="display:inline;">
                <button type="submit" name="codigoActivo" value="<?php echo $codigo; ?>" class="tab-button"
                    style="width: 100px; display: block; margin: 0 auto;">Ver</button>
            </form>
            <br>
            <form action="nana_eliminar.php" method="post" style="display:inline;">
                <button type="submit" name="codigoNana1" id="codigoNana1" value="<?php echo $codigo; ?>"
                    class="tab-button" style="width: 100px; display: block; margin: 0 auto;">Eliminar</button>
            </form>
        </div>
        <br><br>
        <div class="container">
            <h1>Coincidencias</h1>
            <hr>
            <ul style="list-style-type: none; padding: 0; display: flex; gap: 10px;justify-content: space-between;">
                <li class="percentage0-20" style="border-radius: 10px; width: 30px;"></li>
                <li style=" margin: 0 auto; text-align: center;">0%<br>-<br>19%</li>
                <li class="percentage20-40" style="border-radius: 10px; width: 30px;"></li>
                <li style=" margin: 0 auto; text-align: center;">20%<br>-<br>39%</li>
                <li class="percentage40-60" style="border-radius: 10px; width: 30px;">&nbsp;&nbsp;
                </li>
                <li style=" margin: 0 auto; text-align: center;">40%<br>-<br>59%</li>
                <li class="percentage60-80" style="border-radius: 10px; width: 30px;">&nbsp;&nbsp;
                </li>
                <li style=" margin: 0 auto; text-align: center;">60%<br>-<br>79%</li>
                <li class="percentage80-100" style="border-radius: 10px; width: 30px;">&nbsp;&nbsp;
                </li>
                <li style=" margin: 0 auto; text-align: center;">80%<br>-<br>100%</li>
            </ul>
            <hr>
            <table class="div-table" id="tablas" style="margin: 0 auto;">
                <tr class="div-table-row div-table-head">
                    <td class="div-table-cell" style="width: 20%; text-align: center">Foto</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">%</td>
                    <td class="div-table-cell" style="width: 20%; text-align: center">Acción</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <hr>
                    </td>
                </tr>
                <?php
                // Obtener coincidencias con las nanas
                $sqlCasas = "
                    SELECT u.codigo, u.nombre, u.correo, u.fotos, n.*
                    FROM etna_bd_usuarios u
                    JOIN etna_bd_solicitud_casa n ON u.codigo = n.codigo
                    WHERE u.tipo = 'Casa'
                ";
                $resultadoCasas = mysqli_query($conexion, $sqlCasas);

                while ($columnaCasa = mysqli_fetch_array($resultadoCasas)) {
                    $match = 0;

                    if ($columnaCasa['edadMin'] < $edad && $edad < $columnaCasa['edadMax'])
                        $match++;
                    if ($columnaCasa['precioMin'] < $precio && $precio < $columnaCasa['precioMax'])
                        $match++;
                    $comunaArray = explode(', ', $comuna);
                    if (in_array($columnaCasa['comuna'], $comunaArray)) {
                        $match++;
                    }

                    if ($columnaCasa['trabajo'] == "Puertas afuera") {
                        if ($trabajo == "Puertas afuera") {
                            if ($columnaCasa['lun'] == "Si") {
                                if ($lunes == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['mar'] == "Si") {
                                if ($martes == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['mie'] == "Si") {
                                if ($miercoles == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['jue'] == "Si") {
                                if ($jueves == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['vie'] == "Si") {
                                if ($viernes == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['sab'] == "Si") {
                                if ($sabado == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($columnaCasa['dom'] == "Si") {
                                if ($domingo == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            $match++;
                        }
                    } else {
                        if ($trabajo == "Puertas adentro") {
                            $match += 8;
                        }
                    }
                    if ($columnaCasa['ninos'] == "Si") {
                        if ($ninos == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['adulto_mayor'] == "Si") {
                        if ($adulto_mayor == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['mascotas'] == "Si") {
                        if ($mascotas == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['cocinar'] == "Si") {
                        if ($cocinar == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['planchar'] == "Si") {
                        if ($planchar == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['aseo'] == "Si") {
                        if ($aseo == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($columnaCasa['nacionalidad'] == $nacionalidad)
                        $match++;
                    if ($columnaCasa['argentina'] == "Si") {
                        if ($argentina == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['bolivia'] == "Si") {
                        if ($bolivia == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['brasil'] == "Si") {
                        if ($brasil == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['colombia'] == "Si") {
                        if ($colombia == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['ecuador'] == "Si") {
                        if ($ecuador == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['paraguay'] == "Si") {
                        if ($paraguay == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['peru'] == "Si") {
                        if ($peru == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['uruguay'] == "Si") {
                        if ($uruguay == "Si") {
                            $match++;
                        }
                    }
                    if ($columnaCasa['venezuela'] == "Si") {
                        if ($venezuela == "Si") {
                            $match++;
                        }
                    }

                    if ($columnaCasa['documentos'] == $documentos)
                        $match++;

                    $coincidencias = ($match / 20) * 100;

                    if ($coincidencias >= 80) {
                        $class = "percentage80-100";
                    } elseif ($coincidencias >= 60) {
                        $class = "percentage60-80";
                    } elseif ($coincidencias >= 40) {
                        $class = "percentage40-60";
                    } elseif ($coincidencias >= 20) {
                        $class = "percentage20-40";
                    } else {
                        $class = "percentage0-20";
                    }
                    ?>
                    <tr class="div-table-row">
                        <td class="div-table-cell">
                            <?php
                            $foto = $columnaCasa['fotos'];
                            if (!empty($foto)) { ?>
                                <img src="<?php echo $foto; ?>" alt="Foto de Casa"
                                    style="width: 90%; height: auto; box-shadow: 5px 5px 3px #000; border-radius: 10px; margin: 0 auto; text-align: center;">
                            <?php } ?>
                        </td>
                        <td class="div-table-cell">
                            <button type="button"
                                class="<?php echo $class; ?>"><?php echo number_format($coincidencias, 0); ?></button>
                        </td>
                        <td class="div-table-cell">
                            <form action="casa_detalle2.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoCasa" value="<?php echo $columnaCasa['codigo']; ?>"
                                    class="tab-button">Ver</button>
                            </form>
                            <?php
                            include("db.php");
                            // Inicializamos la variable para controlar la visibilidad del botón de chat
                            $mostrarChat = false;

                            // Consultamos la base de datos
                            $sql = "SELECT * FROM etna_bd_mensajes";
                            $resultado = mysqli_query($conexion, $sql);

                            // Iteramos sobre los resultados para verificar la condición
                            while ($columna = mysqli_fetch_array($resultado)) {
                                // Comprobamos la condición específica
                                if ($columna['codigo_casa'] == $columnaCasa['codigo'] && $columna['codigo_nana'] == $codigo) {
                                    $mostrarChat = true; // Si la condición se cumple, permitimos mostrar el botón de chat
                                    break; // Salimos del bucle ya que solo necesitamos un match
                                }
                            }

                            // Mostramos el formulario del botón de chat solo si $mostrarChat es verdadero
                            if ($mostrarChat) {
                                ?>
                                <br><br>
                                <form action="nana_mensajeria.php" method="post" style="display:inline;">
                                    <button type="submit" name="codigoCasa" value="<?php echo $columnaCasa['codigo']; ?>"
                                        class="tab-button">Chat</button>
                                </form>
                                <?php
                            }
                            ?>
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