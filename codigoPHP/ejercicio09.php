<?php
/**
 * Ejercicio 09 (Tema 3) - Ruta del fichero en ejecucion.
 *
 * Mostrar el path donde se encuentra el fichero que se está ejecutando.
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
        <title>Ejercicio 9</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo ("La ruta en ejecucion es: ".$_SERVER['SCRIPT_FILENAME']);
        ?>
    </body>
</html>
