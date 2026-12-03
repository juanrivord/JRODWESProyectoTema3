<?php
/**
 * Ejercicio 18 (Tema 3) - Array de personas recorrido con funciones.
 *
 * Recorrer el array anterior utilizando la funcion array_walk para obtener el mismo resultado.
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
        <title>Ejercicio 18</title>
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

        echo '<h2>Recorrido con la funcion array_walk</h2> <br>';

        // Recorremos primero las filas y luego los asientos de esas filas
        array_walk($oTeatro, function ($fila, $iNumFila) {
            array_walk($fila, function ($oPersona, $iNumAsiento) use ($iNumFila) {

                // Si el asiento tiene el nombre de una persona, lo mostramos
                if ($oPersona !== null) {
                    echo "Fila " . ($iNumFila + 1) . ", Asiento " . ($iNumAsiento + 1) . ": Ocupado por $oPersona <br>";
                }
            });
        });
        ?>
    </body>
</html>