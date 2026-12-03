<?php
/**
 * Ejercicio 12 (Tema 3) - Variables superglobales.
 *
 * Mostrar el contenido de las variables superglobales (utilizando print_r() y foreach()).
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
        <title>Ejercicio 12</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        //POR ACABAR

            echo("Variables superglobales con print_r");

            // Recorrido de $GLOBALS: $nombre es el nombre de la variable y $contenido su valor
            foreach ($GLOBALS as $nombre => $contenido) {
                echo "<h2>$nombre</h2>";
                echo "<pre>";
                print_r($contenido);
                echo "</pre>";
                echo "<hr>";
            }

            // echo("Variables superglobales con foreach()");

            // foreach($GLOBALS as $nombre => $contenido){
            //     echo "<ul>";

            //     foreach ($nombre as $clave => $valor) {

            //         if (is_array($valor)) {
            //             $valor = json_encode($valor);
            //         }
            //         echo "<li><strong>{$clave}:</strong> {$valor}</li>";
            //     }

            //     echo "</ul>";

            // }

            

        ?>
    </body>
</html>
