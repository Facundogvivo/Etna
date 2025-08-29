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
    <title>ETNA | Empleada doméstica</title>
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

        #diasSemana,
        #docNacionalidad {
            width: 80%;
            margin: 0 auto;
            padding: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            box-shadow: 5px 5px 3px #000;
            border-radius: 5px;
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
                <li><?php session_start();
                echo $nombre; ?></li>
                <li><a href="nana_perfil.php">&#128100;</a></li>
                <li><a href="nana.php" class="active">&#128203;</a></li>
                <li><a href="nana_coincidencias.php">&#10004;&#65039;</a></li>
                <li><a href="index.php">&#10060;</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>Registrar solicitud</h1>
            <p style="color: red; margin: 5px">* todos los campos son obligatorios</p>
            <hr>
            <form method="POST" action="nana_action.php">
                <!-- Edad -->
                <label for="txt_edad">&#127874;&nbsp;Edad: <span style="color: red; margin: 5px">*</span></label>
                <input type="number" name="txt_edad" id="txt_edad" placeholder="Indique su edad" required">
                <!-- Sueldo -->
                <label for="txt_precio">&#128178;&nbsp;Sueldo: <span style="color: red; margin: 5px">*</span></label>
                <input type="number" name="txt_precio" id="txt_precio"
                    placeholder="Indique su pretenciones de sueldo por día" required">
                <!-- Comuna -->
                <div>
                    <label for="comuna">&nbsp;Comuna:<span style="color: red; margin: 5px">*</span></label>
                    <select name="comuna[]" id="comuna" required style="width: 100%;" multiple>
                        <option value="" style="display: none;">Seleccione una comuna</option>
                        <option value="indiferente">Indiferente</option>
                        <hr>
                        <option value="Alhué">Alhué</option>
                        <option value="Buin">Buin</option>
                        <option value="Calera de Tango">Calera de Tango</option>
                        <option value="Cerrillos">Cerrillos</option>
                        <option value="Cerro Navia">Cerro Navia</option>
                        <option value="Colina">Colina</option>
                        <option value="Conchalí">Conchalí</option>
                        <option value="Curacaví">Curacaví</option>
                        <option value="El Bosque">El Bosque</option>
                        <option value="El Monte">El Monte</option>
                        <option value="Estación Central">Estación Central</option>
                        <option value="Huechuraba">Huechuraba</option>
                        <option value="Independencia">Independencia</option>
                        <option value="Isla de Maipo">Isla de Maipo</option>
                        <option value="La Cisterna">La Cisterna</option>
                        <option value="La Florida">La Florida</option>
                        <option value="La Granja">La Granja</option>
                        <option value="La Pintana">La Pintana</option>
                        <option value="La Reina">La Reina</option>
                        <option value="Las Condes">Las Condes</option>
                        <option value="Lampa">Lampa</option>
                        <option value="Lo Barnechea">Lo Barnechea</option>
                        <option value="Lo Espejo">Lo Espejo</option>
                        <option value="Lo Prado">Lo Prado</option>
                        <option value="Macul">Macul</option>
                        <option value="Maipú">Maipú</option>
                        <option value="María Pinto">María Pinto</option>
                        <option value="Melipilla">Melipilla</option>
                        <option value="Ñuñoa">Ñuñoa</option>
                        <option value="Padre Hurtado">Padre Hurtado</option>
                        <option value="Paine">Paine</option>
                        <option value="Pedro Aguirre Cerda">Pedro Aguirre Cerda</option>
                        <option value="Peñaflor">Peñaflor</option>
                        <option value="Peñalolén">Peñalolén</option>
                        <option value="Pirque">Pirque</option>
                        <option value="Providencia">Providencia</option>
                        <option value="Pudahuel">Pudahuel</option>
                        <option value="Puente Alto">Puente Alto</option>
                        <option value="Quilicura">Quilicura</option>
                        <option value="Quinta Normal">Quinta Normal</option>
                        <option value="Recoleta">Recoleta</option>
                        <option value="Renca">Renca</option>
                        <option value="San Bernardo">San Bernardo</option>
                        <option value="San Joaquín">San Joaquín</option>
                        <option value="San José de Maipo">San José de Maipo</option>
                        <option value="San Miguel">San Miguel</option>
                        <option value="San Pedro">San Pedro</option>
                        <option value="San Ramón">San Ramón</option>
                        <option value="Santiago">Santiago</option>
                        <option value="Talagante">Talagante</option>
                        <option value="Tiltil">Tiltil</option>
                        <option value="Vitacura">Vitacura</option>
                    </select>
                </div>
                <hr>
                <!-- trabajo -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#128119;&nbsp;Trabajo <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#128652;<br><span
                                class="descripcion">puertas<br>afuera</span></span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="trabajo1"
                                data-hidden-input="trabajo" data-unchecked-value="Puertas adentro"
                                data-checked-value="Puertas afuera" id="trabajoToggle">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#128719;&#65039;<br><span
                                class="descripcion">puertas<br>adentro</span></span>
                        <input type="hidden" name="trabajo" id="trabajo" class="internet-access-hidden"
                            value="Puertas adentro">
                    </div>
                </div>
                <!-- Contenedor de los días de la semana -->
                <div id="diasSemana" style="display: none;">
                    <!-- Lunes -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127762;&nbsp;Lunes</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="lunes1"
                                    id="lunes1" data-hidden-input="lunes" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="lunes" id="lunes" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                    <!-- Martes -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127763;&nbsp;Martes</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="martes1"
                                    id="martes1" data-hidden-input="martes" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="martes" id="martes" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                    <!-- Miercoles -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127764;&nbsp;Miércoles</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="miercoles1"
                                    id="miercoles1" data-hidden-input="miercoles" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="miercoles" id="miercoles" class="internet-access-hidden"
                                value="Si">
                        </div>
                    </div>
                    <!-- Jueves -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127765;&nbsp;Jueves</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="jueves1"
                                    id="jueves1" data-hidden-input="jueves" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="jueves" id="jueves" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                    <!-- Viernes -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127766;&nbsp;Viernes</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="viernes1"
                                    id="viernes1" data-hidden-input="viernes" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="viernes" id="viernes" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                    <!-- Sabado -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127767;&nbsp;Sábado</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="sabado1"
                                    id="sabado1" data-hidden-input="sabado" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="sabado" id="sabado" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                    <!-- Domingo -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127768;&nbsp;Domingo</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="domingo1"
                                    id="domingo1" data-hidden-input="domingo" data-unchecked-value="No"
                                    data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="domingo" id="domingo" class="internet-access-hidden" value="Si">
                        </div>
                    </div>
                </div>
                <hr>

                <script>
                    // Selecciona el toggle de trabajo y el contenedor de los días de la semana
                    const trabajoToggle = document.getElementById('trabajoToggle');
                    const diasSemana = document.getElementById('diasSemana');

                    // Agrega el evento change al toggle
                    trabajoToggle.addEventListener('change', function () {
                        if (trabajoToggle.checked) {
                            diasSemana.style.display = 'block';
                        } else {
                            diasSemana.style.display = 'none';
                            document.getElementById('lunes1').checked = true;
                            document.getElementById('lunes').value = "Si";
                            document.getElementById('martes1').checked = true;
                            document.getElementById('martes').value = "Si";
                            document.getElementById('miercoles1').checked = true;
                            document.getElementById('miercoles').value = "Si";
                            document.getElementById('jueves1').checked = true;
                            document.getElementById('jueves').value = "Si";
                            document.getElementById('viernes1').checked = true;
                            document.getElementById('viernes').value = "Si";
                            document.getElementById('sabado1').checked = true;
                            document.getElementById('sabado').value = "Si";
                            document.getElementById('domingo1').checked = true;
                            document.getElementById('domingo').value = "Si";
                        }
                    });

                </script>
                <!-- Cuidado de niños -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#128118;&nbsp;Cuidado<br>de niños <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="ninos1"
                                data-hidden-input="ninos" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="ninos" id="ninos" class="internet-access-hidden" value="No">
                    </div>
                </div>
                <!-- Cuidado de adulto mayor -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#129491;&nbsp;Cuidado<br>adulto mayor <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="adulto_mayor1"
                                data-hidden-input="adulto_mayor" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="adulto_mayor" id="adulto_mayor" class="internet-access-hidden"
                            value="No">
                    </div>
                </div>
                <!-- Cuidado de mascotas -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#128054;&nbsp;Cuidado<br>de mascotas <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="mascotas1"
                                data-hidden-input="mascotas" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="mascotas" id="mascotas" class="internet-access-hidden" value="No">
                    </div>
                </div>
                <hr>

                <!-- Cocinar -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#127837;&nbsp;Cocinar <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="cocinar1"
                                data-hidden-input="cocinar" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="cocinar" id="cocinar" class="internet-access-hidden" value="No">
                    </div>
                </div>
                <!-- Planchar -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#128084;&nbsp;Planchar <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="planchar1"
                                data-hidden-input="planchar" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="planchar" id="planchar" class="internet-access-hidden" value="No">
                    </div>
                </div>
                <!-- Aseo -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#129529;&nbsp;Aseo <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="aseo1"
                                data-hidden-input="aseo" data-unchecked-value="No" data-checked-value="Si">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;">&#10060;</span>
                        <input type="hidden" name="aseo" id="aseo" class="internet-access-hidden" value="No">
                    </div>
                </div>
                <hr>
                <!-- Pais -->
                <div class="toggle-container">
                    <label class="toggle-label" style="float: left">&#9992;&#65039;&nbsp;País <span
                            style="color: red; margin: 5px">*</span></label>
                    <div class="toggle-wrapper" style="float: right">
                        <span class="option" style="width: 25px;"><span class="descripcion"><img
                                    src="images/planeta-tierra.png" style="width: 20px"></label></span></span>
                        <label class="switch">
                            <input type="checkbox" class="toggle-option internet-access" name="nacionalidad1"
                                data-hidden-input="nacionalidad" data-unchecked-value="Chilena"
                                data-checked-value="Extranjera" id="nacionalidadToggle">
                            <span class="slider"></span>
                        </label>
                        <span class="option" style="width: 25px;"><span class="descripcion"><img
                                    src="images/ban-chile.png" style="width: 20px"></span></span>
                        <input type="hidden" name="nacionalidad" id="nacionalidad" class="internet-access-hidden"
                            value="Chilena">
                    </div>
                </div>

                <!-- Contenedor de los días de la semana -->
                <div id="docNacionalidad" style="display: none;">
                    <!-- Carnet -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#128195;&nbsp;Carnet</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input checked type="checkbox" class="toggle-option internet-access" name="documentos1"
                                    data-hidden-input="documentos" data-unchecked-value="En proceso"
                                    data-checked-value="Al dia">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="documentos" id="documentos" class="internet-access-hidden"
                                value="Al dia">
                        </div>
                    </div>
                    <!-- Argentina -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-argentina.png" style="width: 20px"></span>&nbsp;Argentina</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="argentina1"
                                    data-hidden-input="argentina" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="argentina" id="argentina" class="internet-access-hidden"
                                value="No">
                        </div>
                    </div>
                    <!-- Bolivia -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-bolivia.png" style="width: 20px"></span>&nbsp;Bolivia</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="bolivia1"
                                    data-hidden-input="bolivia" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="bolivia" id="bolivia" class="internet-access-hidden" value="No">
                        </div>
                    </div>
                    <!-- Brasil -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-brasil.png" style="width: 20px"></span>&nbsp;Brasil</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="brasil1"
                                    data-hidden-input="brasil" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="brasil" id="brasil" class="internet-access-hidden" value="No">
                        </div>
                    </div>
                    <!-- Colombia -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-colombia.png" style="width: 20px"></span>&nbsp;Colombia</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="colombia1"
                                    data-hidden-input="colombia" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="colombia" id="colombia" class="internet-access-hidden"
                                value="No">
                        </div>
                    </div>
                    <!-- Ecuador -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-ecuador.png" style="width: 20px"></span>&nbsp;Ecuador</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="ecuador1"
                                    data-hidden-input="ecuador" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="ecuador" id="ecuador" class="internet-access-hidden" value="No">
                        </div>
                    </div>
                    <!-- Paraguay -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-paraguay.png" style="width: 20px"></span>&nbsp;Paraguay</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="paraguay1"
                                    data-hidden-input="paraguay" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="paraguay" id="paraguay" class="internet-access-hidden"
                                value="No">
                        </div>
                    </div>
                    <!-- Peru -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-peru.png" style="width: 20px"></span>&nbsp;Perú</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="peru1"
                                    data-hidden-input="peru" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="peru" id="peru" class="internet-access-hidden" value="No">
                        </div>
                    </div>
                    <!-- Uruguay -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-uruguay.png" style="width: 20px"></span>&nbsp;Uruguay</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="uruguay1"
                                    data-hidden-input="uruguay" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="uruguay" id="uruguay" class="internet-access-hidden" value="No">
                        </div>
                    </div>
                    <!-- Venezuela -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left"><span class="descripcion"><img
                                    src="images/ban-venezuela.png" style="width: 20px"></span>&nbsp;Venezuela</label>
                        <div class="toggle-wrapper" style="float: right">
                            <span class="option" style="width: 25px;">&#10004;&#65039;</span>
                            <label class="switch">
                                <input type="checkbox" class="toggle-option internet-access" name="venezuela1"
                                    data-hidden-input="venezuela" data-unchecked-value="No" data-checked-value="Si">
                                <span class="slider"></span>
                            </label>
                            <span class="option" style="width: 25px;">&#10060;</span>
                            <input type="hidden" name="venezuela" id="venezuela" class="internet-access-hidden"
                                value="No">
                        </div>
                    </div>
                    <!-- Otro pais -->
                    <div class="toggle-container">
                        <label class="toggle-label" style="float: left">&#127769;&nbsp;Otro país</label>

                        <input type="text" name="otroPais" id="otroPais" class="internet-access-hidden"
                            value="Introduce el país">
                    </div>
                </div>

                <script>
                    // Selecciona el toggle de nacionalidad y el contenedor de los documentos de nacionalidad
                    const nacionalidadToggle = document.getElementById('nacionalidadToggle');
                    const docNacionalidad = document.getElementById('docNacionalidad');

                    // Elementos dentro de docNacionalidad
                    const documentos1 = document.querySelector('input[name="documentos1"]');
                    const documentos = document.getElementById('documentos');
                    const argentina1 = document.querySelector('input[name="argentina1"]');
                    const argentina = document.getElementById('argentina');
                    const bolivia1 = document.querySelector('input[name="bolivia1"]');
                    const bolivia = document.getElementById('bolivia');
                    const brasil1 = document.querySelector('input[name="brasil1"]');
                    const brasil = document.getElementById('brasil');
                    const colombia1 = document.querySelector('input[name="colombia1"]');
                    const colombia = document.getElementById('colombia');
                    const ecuador1 = document.querySelector('input[name="ecuador1"]');
                    const ecuador = document.getElementById('ecuador');
                    const paraguay1 = document.querySelector('input[name="paraguay1"]');
                    const paraguay = document.getElementById('paraguay');
                    const peru1 = document.querySelector('input[name="peru1"]');
                    const peru = document.getElementById('peru');
                    const uruguay1 = document.querySelector('input[name="uruguay1"]');
                    const uruguay = document.getElementById('uruguay');
                    const venezuela1 = document.querySelector('input[name="venezuela1"]');
                    const venezuela = document.getElementById('venezuela');

                    // Agrega el evento change al toggle
                    nacionalidadToggle.addEventListener('change', function () {
                        if (nacionalidadToggle.checked) {
                            docNacionalidad.style.display = 'block';
                        } else {
                            docNacionalidad.style.display = 'none';

                            // Restablecer los valores predeterminados
                            documentos1.checked = true;
                            documentos.value = "Al dia";
                            argentina1.checked = false;
                            argentina.value = "No";
                            bolivia1.checked = false;
                            bolivia.value = "No";
                            brasil1.checked = false;
                            brasil.value = "No";
                            colombia1.checked = false;
                            colombia.value = "No";
                            ecuador1.checked = false;
                            ecuador.value = "No";
                            paraguay1.checked = false;
                            paraguay.value = "No";
                            peru1.checked = false;
                            peru.value = "No";
                            uruguay1.checked = false;
                            uruguay.value = "No";
                            venezuela1.checked = false;
                            venezuela.value = "No";
                        }
                    });
                </script>

                <br>
                <div>
                    <label for="experiencia">&nbsp;Experiencia: <span style="color: red; margin: 5px">*</span></label>
                    <textarea name="experiencia" id="experiencia" placeholder="Ingrese la experiencia aquí" rows="10"
                        cols="50"></textarea>
                </div>
                <hr>
                <!-- Telefono referencia -->
                <label for="txt_ref_telefono">&#128222;&nbsp;Teléfono referencia: <span
                        style="color: red; margin: 5px">*</span></label>
                <input type="text" name="txt_ref_telefono" id="txt_ref_telefono"
                    placeholder="Indique el teléfono de la referencia" required">
                <!-- Nombre referencia -->
                <label for="txt_ref_nombre">&#128105;&nbsp;Nombre referencia: <span
                        style="color: red; margin: 5px">*</span></label>
                <input type="text" name="txt_ref_nombre" id="txt_ref_nombre"
                    placeholder="Indique el nombre de la referencia" required">
                <hr>
                <button type="submit" id="registrarSolicitud">Registrar Solicitud</button>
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
                    style="width: 25px; border-radius: 5px;" />
            </p>
        </div>
    </footer>

    <script>
        document.getElementById('currentYear').textContent = new Date().getFullYear();
    </script>
    <script>
        document.querySelectorAll('.internet-access').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                // Obtener el nombre del input oculto asociado desde el atributo data-hidden-input
                const hiddenInputName = this.getAttribute('data-hidden-input');
                const hiddenInput = document.querySelector(`input[name="${hiddenInputName}"]`);

                // Obtener los valores de los atributos data-checked-value y data-unchecked-value
                const checkedValue = this.getAttribute('data-checked-value');
                const uncheckedValue = this.getAttribute('data-unchecked-value');

                // Asignar el valor correspondiente al input oculto según el estado del checkbox
                hiddenInput.value = this.checked ? checkedValue : uncheckedValue;
            });
        });
    </script>
</body>

</html>