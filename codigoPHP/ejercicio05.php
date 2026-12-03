<?php
/**
 * Ejercicio 05 (Tema 3) - Marca de tiempo (timestamp).
 *
 * Inicializar y mostrar una variable que tiene una marca de tiempo (timestamp).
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
        <title>Ejercicio 5</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";
    
        // Variable que almacena la funcion time()
        $tTimestamp = time();
        
        // devuelve el valor en segundos
        echo '<p>Variable $tTimestamp que devuelve los segundos en enteros: </p>'.$tTimestamp;
    ?>
    </body>
</html>
