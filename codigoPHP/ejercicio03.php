<?php
/**
 * Ejercicio 03 (Tema 3) - Fecha y hora actual en castellano.
 *
 * Mostrar en tu página index la fecha y hora actual formateada en castellano,
 * utilizando la clase DateTime.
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
        <title>Ejercicio 3</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";
        //Poner la zona por defecto en Europa/Madrid
        date_default_timezone_set('Europe/Madrid');
        //Inicializar la variable $dFechaActual de tipo DateTime con la fecha y hora actual.
        $dFechaActual = new DateTime();
        //Mostrar el dia, mes anyo y hora actual
        echo '<p>Hoy es '.$dFechaActual->format("d").' de '.$dFechaActual->format("M").' de '.$dFechaActual->format("Y").' y son las '.$dFechaActual->format("H:i").' horas</p>';
        //Mostrar la fecha con /
        echo "La fecha de hoy es ".$dFechaActual->format("d/m/Y");
        echo '</br>';
        //Mostrar la fecha con -
        echo "La fecha de hoy es ".$dFechaActual->format("d-m-Y");
        echo '</br>';
        //Mostrar el anyo
        echo "El año actual es ".$dFechaActual->format("Y");
        echo '</br>';
        //Mostrar el dia de la semana
        echo "El dia de la semana es ".$dFechaActual->format("l");
        echo '</br>';
        //Mostrar la hora
        echo "La hora actual es ".$dFechaActual->format("H:i");
        echo '</br>';
        //Mostrar la marca de tiempo actual
        echo "La marca de tiempo actual es ".$dFechaActual->getTimestamp();
        echo '</br>';
        //Inicializar la variable $dFechaCumpleanos de tipo DateTime con la fecha de nacimiento
        $dFechaCumpleanos = new DateTime('1999-10-21');
        //Mostrar la fecha de cumpleaños con /
        echo '</br>';
        echo "La fecha de nacimiento es ".$dFechaCumpleanos->format("d/m/Y");
        echo '</br>';
        //Mostrar la fecha con -
        echo "La fecha de nacimiento es ".$dFechaCumpleanos->format("d-m-Y");
        echo '</br>';
        //Mostrar el año
        echo "El año de nacimiento es ".$dFechaCumpleanos->format("Y");
        echo '</br>';
        //Mostrar el dia de la semana de nacimiento
        echo "El dia de la semana de nacimiento es ".$dFechaCumpleanos->format("l");
        echo '</br>';
    ?>
    </body>
</html>
