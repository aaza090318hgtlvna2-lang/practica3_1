<html>
<head>
    <title>Resumen del paquete</title>
</head>
<body>
    <h1>Resumen del paquete turístico</h1>

    <?php
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $cont_destinos = 0;
    $cont_actividades = 0;
    $cont_servicios = 0;

    echo "<h2>Datos del cliente</h2>";
    echo "<p>Nombre: " . $nombre . "</p>";
    echo "<p>Correo: " . $correo . "</p>";

    echo "<h2>Destinos seleccionados</h2>";
    if (isset($_POST['destinos'])) {
        $destinos = $_POST['destinos'];
        echo "<ul>";
        foreach ($destinos as $d) {
            echo "<li>" . $d . "</li>";
            $cont_destinos++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningún elemento</p>";
    }
    echo "<p>Total de destinos: " . $cont_destinos . "</p>";

    echo "<h2>Actividades seleccionadas</h2>";
    if (isset($_POST['actividades'])) {
        $actividades = $_POST['actividades'];
        echo "<ul>";
        foreach ($actividades as $a) {
            echo "<li>" . $a . "</li>";
            $cont_actividades++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningún elemento</p>";
    }
    echo "<p>Total de actividades: " . $cont_actividades . "</p>";

    echo "<h2>Servicios adicionales seleccionados</h2>";
    if (isset($_POST['servicios'])) {
        $servicios = $_POST['servicios'];
        echo "<ul>";
        foreach ($servicios as $s) {
            echo "<li>" . $s . "</li>";
            $cont_servicios++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningún elemento</p>";
    }
    echo "<p>Total de servicios: " . $cont_servicios . "</p>";

    $total_general = $cont_destinos + $cont_actividades + $cont_servicios;
    echo "<h2>Total general de elementos seleccionados: " . $total_general . "</h2>";
    ?>

    <br>
    <a href="index.php">Volver al formulario</a>
</body>
</html>
