<?php
/**
 * Ejercicio 06 (Tema 3) - Operar con fechas.
 *
 * Operar con fechas: calcular la fecha de dentro de 60 días con la clase DateTime.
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
        <title>Ejercicio 6</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";
        // Sacamos el tiempo actual en la variable $oFecha de tipo DateTime
        $oFecha = new DateTime();

        // Suma de 60 dias con el parametro modify
        $oFecha->modify('+60 days');
        
        // Fecha formateada con el formato (dia-mes-año)
        echo "Fecha formateada con la suma de 60 dias: ".$oFecha->format('d-m-Y')."\n";
    ?>
    </body>
</html>
