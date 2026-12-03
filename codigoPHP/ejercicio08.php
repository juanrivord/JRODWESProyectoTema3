<?php
/**
 * Ejercicio 08 (Tema 3) - Direccion IP del cliente.
 *
 * Mostrar la dirección IP del equipo desde el que estás accediendo.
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
        <title>Ejercicio 8</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo ("La direccion IP del equipo es: ".$_SERVER['REMOTE_ADDR']);
        ?>
    </body>
</html>
