<?php
/**
 * Ejercicio 10 (Tema 3) - Contenido del fichero en ejecucion.
 *
 * Mostrar el contenido del fichero que se está ejecutando.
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
        <title>Ejercicio 10</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo "<pre>" . htmlspecialchars(file_get_contents($_SERVER['SCRIPT_FILENAME'])) . "</pre>";
        ?>
    </body>
</html>
