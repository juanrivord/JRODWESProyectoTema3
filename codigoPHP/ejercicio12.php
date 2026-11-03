<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        //POR ACABAR

            echo("Variables superglobales con print_r");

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
