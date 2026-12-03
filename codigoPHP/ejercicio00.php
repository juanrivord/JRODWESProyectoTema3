<?php
/**
 * Ejercicio 00 (Tema 3) - Hola mundo.
 *
 * Muestra el texto "Hola mundo" y la informacion de phpinfo().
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
        <title>Ejercicio 0</title>
    </head>
    <body>
        <?php
        // Saludo y enlace de vuelta al indice
        echo("Hola mundo<br>");
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a>";
        // Informacion de la configuracion de PHP en el servidor
        phpinfo();
        ?>
    </body>
</html>
