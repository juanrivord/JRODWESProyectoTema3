<?php
/**
 * Ejercicio 04 (Tema 3) - Fecha y hora actual en Oporto.
 *
 * Mostrar en tu página index la fecha y hora actual en Oporto formateada en portugués,
 * utilizando la clase DateTime con la zona horaria Europe/Lisbon.
 *
 * @author Juan Rivera Ordóñez
 * @since 01/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 4</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";
        //Inicializar las variables $dFechaEspana y $dFechaOporto de tipo DateTime con la zona horaria de cada ciudad.
        $dFechaEspana = new DateTime(null, new DateTimeZone('Europe/Madrid'));
        $dFechaOporto = new DateTime(null, new DateTimeZone('Europe/Lisbon'));
        //Mostrar el dia, mes año y hora actual en Oporto. Format pertenece a la clase DateTime y formatea las fechas. Permite dar un formato personalizado a objetos de fecha
        echo '<p>Hoy es '.$dFechaOporto->format("d").' de '.$dFechaOporto->format("M").' de '.$dFechaOporto->format("Y").' y son las '.$dFechaOporto->format("H:i").' horas en Oporto</p>';
        //Mostrar el dia, mes año y hora actual en España.
        echo '<p>Hoy es '.$dFechaEspana->format("d").' de '.$dFechaEspana->format("M").' de '.$dFechaEspana->format("Y").' y son las '.$dFechaEspana->format("H:i").' horas en España</p>';
    ?>
    </body>
</html>
