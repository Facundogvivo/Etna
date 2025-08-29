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
        etna_bd_solicitud_casa s 
    ON 
        u.codigo = s.codigo
    WHERE 
        u.correo = '$correoActivo'
";

$resultado = mysqli_query($conexion, $sql);
if ($columna = mysqli_fetch_array($resultado)) {
    // Asignación de variables de la solicitud de casa
    $edadMin_casa = $columna['edadMin'];
    $edadMax_casa = $columna['edadMax'];
    $precioMin_casa = $columna['precioMin'];
    $precioMax_casa = $columna['precioMax'];
    $comuna_casa = $columna['comuna'];
    $trabajo_casa = $columna['trabajo'];
    $lunes_casa = $columna['lun'];
    $martes_casa = $columna['mar'];
    $miercoles_casa = $columna['mie'];
    $jueves_casa = $columna['jue'];
    $viernes_casa = $columna['vie'];
    $sabado_casa = $columna['sab'];
    $domingo_casa = $columna['dom'];
    $ninos_casa = $columna['ninos'];
    $adulto_mayor_casa = $columna['adulto_mayor'];
    $mascotas_casa = $columna['mascotas'];
    $cocinar_casa = $columna['cocinar'];
    $planchar_casa = $columna['planchar'];
    $aseo_casa = $columna['aseo'];
    $nacionalidad_casa = $columna['nacionalidad'];
    $argentina_casa = $columna['argentina'];
    $bolivia_casa = $columna['bolivia'];
    $brasil_casa = $columna['brasil'];
    $colombia_casa = $columna['colombia'];
    $ecuador_casa = $columna['ecuador'];
    $paraguay_casa = $columna['paraguay'];
    $peru_casa = $columna['peru'];
    $uruguay_casa = $columna['uruguay'];
    $venezuela_casa = $columna['venezuela'];
    $documentos_casa = $columna['documentos'];
} else {

    echo "<!DOCTYPE html>
    <html lang='es'>
        <head>
            <meta charset='utf-8' />
        </head>
        <body>
            <script>
                alert('Error: No se encontró el usuario o la solicitud.'); window.location='casa_coincidencias.php' 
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
    <title>ETNA | Dueña(o) de casa</title>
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
                <li><a href="casa_perfil.php">&#128100;</a></li>
                <li><a href="casa.php">&#128203;</a></li>
                <li><a href="casa_coincidencias.php" class="active">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">

            <h1>Mi Solicitud</h1>
            <hr>
            <form action="casa_detalle1.php" method="post" style="display:inline;">
                <button type="submit" name="codigoCasa" value="<?php echo $codigo; ?>" class="tab-button"
                    style="width: 100px; display: block; margin: 0 auto;">Ver</button>
            </form>
            <br>
            <form action="casa_eliminar.php" method="post" style="display:inline;">
                <button type="submit" name="codigoCasa1" id="codigoCasa1" value="<?php echo $codigo; ?>"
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
            <table class="div-table" id="tablas" style="margin: 0 auto">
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
                $sqlNanas = "
                    SELECT u.codigo, u.nombre, u.correo, u.fotos, n.*
                    FROM etna_bd_usuarios u
                    JOIN etna_bd_solicitud_nana n ON u.codigo = n.codigo
                    WHERE u.tipo = 'Nana'
                ";
                $resultadoNanas = mysqli_query($conexion, $sqlNanas);

                while ($columnaNana = mysqli_fetch_array($resultadoNanas)) {
                    $match = 0;

                    if ($edadMin_casa < $columnaNana['edad'] && $columnaNana['edad'] < $edadMax_casa)
                        $match++;
                    if ($precioMin_casa < $columnaNana['precio'] && $columnaNana['precio'] < $precioMax_casa)
                        $match++;
                    if ($comuna_casa == $columnaNana['comuna'])
                        $match++;
                    $comunaArray = explode(', ', $columnaNana['comuna']);
                    if (in_array($comuna_casa, $comunaArray)) {
                        $match++;
                    }
                    if ($trabajo_casa == "Puertas afuera") {
                        if ($columnaNana['trabajo'] == "Puertas afuera") {
                            if ($lunes_casa == "Si") {
                                if ($columnaNana['lun'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($martes_casa == "Si") {
                                if ($columnaNana['mar'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($miercoles_casa == "Si") {
                                if ($columnaNana['mie'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($jueves_casa == "Si") {
                                if ($columnaNana['jue'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($viernes_casa == "Si") {
                                if ($columnaNana['vie'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($sabado_casa == "Si") {
                                if ($columnaNana['sab'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            if ($domingo_Casa == "Si") {
                                if ($columnaNana['dom'] == "Si") {
                                    $match++;
                                }
                            } else {
                                $match++;
                            }
                            $match++;
                        }
                    } else {
                        if ($columnaNana['trabajo'] == "Puertas adentro") {
                            $match += 8;
                        }
                    }
                    if ($ninos_casa == "Si") {
                        if ($columnaNana['ninos'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($adulto_mayor_casa == "Si") {
                        if ($columnaNana['adulto_mayor'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($mascotas_casa == "Si") {
                        if ($columnaNana['mascotas'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($cocinar_casa == "Si") {
                        if ($columnaNana['cocinar'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($planchar_casa == "Si") {
                        if ($columnaNana['planchar'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($aseo_casa == "Si") {
                        if ($columnaNana['aseo'] == "Si") {
                            $match++;
                        }
                    } else {
                        $match++;
                    }
                    if ($nacionalidad_casa == $columnaNana['nacionalidad'])
                        $match++;
                    if ($argentina_casa == "Si") {
                        if ($columnaNana['argentina'] == "Si") {
                            $match++;
                        }
                    }
                    if ($bolivia_casa == "Si") {
                        if ($columnaNana['bolivia'] == "Si") {
                            $match++;
                        }
                    }
                    if ($brasil_casa == "Si") {
                        if ($columnaNana['brasil'] == "Si") {
                            $match++;
                        }
                    }
                    if ($colombia_casa == "Si") {
                        if ($columnaNana['colombia'] == "Si") {
                            $match++;
                        }
                    }
                    if ($ecuador_casa == "Si") {
                        if ($columnaNana['ecuador'] == "Si") {
                            $match++;
                        }
                    }
                    if ($paraguay_casa == "Si") {
                        if ($columnaNana['paraguay'] == "Si") {
                            $match++;
                        }
                    }
                    if ($peru_casa == "Si") {
                        if ($columnaNana['peru'] == "Si") {
                            $match++;
                        }
                    }
                    if ($uruguay_casa == "Si") {
                        if ($columnaNana['uruguay'] == "Si") {
                            $match++;
                        }
                    }
                    if ($venezuela_casa == "Si") {
                        if ($columnaNana['venezuela'] == "Si") {
                            $match++;
                        }
                    }


                    if ($documentos_casa == $columnaNana['documentos'])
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
                            $foto = $columnaNana['fotos'];
                            if (!empty($foto)) { ?>
                                <img src="<?php echo $foto; ?>" alt="Foto de Nana"
                                    style="width: 90%; height: auto; box-shadow: 5px 5px 3px #000; border-radius: 10px; margin: 0 auto; text-align: center;">
                            <?php } ?>
                        </td>
                        <td class="div-table-cell">
                            <button type="button"
                                class="<?php echo $class; ?>"><?php echo number_format($coincidencias, 0); ?></button>
                        </td>
                        <td class="div-table-cell"
                            style="display: flex; justify-content: center; align-items: center; gap: 10px; height: 100%;">
                            <form action="nana_detalle1.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoActivo" value="<?php echo $columnaNana['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#128065;&#65039;</button>
                            </form>
                            <form action="casa_mensajeria.php" method="post" style="display:inline;">
                                <button type="submit" name="codigoNana" value="<?php echo $columnaNana['codigo']; ?>"
                                    class="tab-button" style="width: 50px">&#128172;</button>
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