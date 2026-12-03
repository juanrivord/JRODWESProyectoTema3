<?php
/**
 * Ejercicio 02 (Tema 3) - Variable heredoc.
 *
 * Inicializar y mostrar una variable heredoc.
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
        <title>Ejercicio 2</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";
        
        $sNombre = "Juan"; // Nombre que se inserta dentro del heredoc
        
        
        echo("Hecho con EOT (heredoc):<br>");
        // Cadena de varias lineas creada con heredoc, las variables se sustituyen por su valor
        $sCadena = <<<EOT
        Hola, $sNombre. 
        Este texto abarca varias líneas.
        No necesitas usar las comillas dobles (") ni las simples (').
        EOT;
                
        echo $sCadena;
        ?>
    </body>
</html>
