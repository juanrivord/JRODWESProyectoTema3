<?php
/**
 * Ejercicio 16 (Tema 3) - Sueldo semanal recorriendo el array con funciones.
 *
 * Recorrer el array anterior utilizando funciones (reset, key, current, next)
 * para obtener el mismo resultado.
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
        <title>Ejercicio 16</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo("<h2>Array normal</h2>");
        
        // Array asociativo con el dia de la semana como clave y el sueldo como valor
        $aSueldosPercibidosAsociativo = [
        "Lunes" => 50,
        "Martes" => 60,
        "Miercoles" => 55,
        "Jueves" => 56,
        "Viernes" => 20,
        "Sabado" => 40,
        "Domingo" => 10];
        $fSueldoSemanal = 0.0; // Acumulador del sueldo semanal

        // Colocamos el puntero interno al principio y recorremos el array con key, current y next
        reset($aSueldosPercibidosAsociativo);

        while (key($aSueldosPercibidosAsociativo) != null) {
            echo 'El dia de la semana '.key($aSueldosPercibidosAsociativo).'</br>';
            
            echo 'El sueldo de ese dia es '.current($aSueldosPercibidosAsociativo).'</br>';

            echo('<br>');

            $fSueldoSemanal+=current($aSueldosPercibidosAsociativo);
            
            next($aSueldosPercibidosAsociativo);
        }
        

        echo("El valor total percibido es una semana es: ".$fSueldoSemanal."€");
        ?>
    </body>
</html>