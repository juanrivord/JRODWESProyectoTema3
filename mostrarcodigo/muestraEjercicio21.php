<?php
/**
 * Proyecto Tema 3 - Mostrar codigo de ejercicio21.php.
 *
 * Muestra el codigo fuente del archivo ejercicio21.php resaltado con highlight_file()
 * junto con el codigo del archivo de tratamiento Tratamiento.php.
 *
 * @author Juan Rivera Ordóñez
 * @since 08/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Código de ejercicio21.php</title>
    </head>
    <body>
        <?php
        $archivo = '../codigoPHP/ejercicio21.php'; // Ruta del archivo cuyo codigo se va a mostrar
        $archivoTratamiento = '../codigoPHP/Tratamiento.php'; // Ruta del archivo de tratamiento que tambien se muestra
 
        // Si el archivo existe se muestra su codigo resaltado, si no, un mensaje de error
        if ($archivo && file_exists($archivo) && $archivoTratamiento && file_exists($archivoTratamiento)) {
            echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><hr>";
            echo "<h2>Viendo el codigo de: " . htmlspecialchars($archivo) . "</h2>";
            highlight_file($archivo);
            // funcion nativa de PHP, lee el archivo y lo imprime con colores.
        
            // Archivo del tratamiento
            echo "<h2>Viendo el codigo de: " . htmlspecialchars($archivoTratamiento) . "</h2>";
            highlight_file($archivoTratamiento);
            // funcion nativa de PHP, lee el archivo y lo imprime con colores.
        
        } else {
            echo "<h2>Error: El archivo no existe.</h2>";
            echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a>";
        }
        ?>
    </body>
</html>
