<?php
/**
 * Ejercicio 07 (Tema 3) - Nombre del fichero en ejecucion.
 *
 * Mostrar el nombre del fichero que se está ejecutando.
 *
 * @author Juan Rivera Ordóñez
 * @since 07/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 7</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo ("El fichero en ejecucion es: ".basename(__FILE__));
        ?>
    </body>
</html>
