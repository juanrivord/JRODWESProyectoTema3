<?php
/**
 * Ejercicio 17 (Tema 3) - Array de personas en un teatro.
 *
 * Inicializar y recorrer con foreach un array bidimensional de nombres de personas
 * que ocupan los asientos de un teatro (20 filas x 15 asientos).
 *
 * @author Juan Rivera Ordóñez
 * @since 09/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 17</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        // Array bidimensional del teatro: 20 filas de 15 asientos, todos vacios (null)
        $oTeatro = array_fill(0, 20, array_fill(0, 15, null));

        // Asientos ocupados por algunas personas
        $oTeatro[0][4] = "Carlos";
        $oTeatro[3][11] = "Alberto";
        $oTeatro[7][2] = "Raul";
        $oTeatro[14][14] = "Juan";
        $oTeatro[19][0] = "Juanmi";

        echo '<h2>Recorrido con foreach</h2> <br>';

        foreach ($oTeatro as $iNumFila => $fila) {
            foreach ($fila as $iNumAsiento => $oPersona) {
                if ($oPersona !== null) {
                    echo "Fila " . ($iNumFila + 1) . ", Asiento " . ($iNumAsiento + 1) . ": Ocupado por $oPersona<br>";
                }
            }
        }
        ?>
    </body>
</html>