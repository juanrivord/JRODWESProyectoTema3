<?php
/**
 * Ejercicio 15 (Tema 3) - Sueldo semanal con arrays.
 *
 * Crear e inicializar un array con el sueldo percibido de lunes a domingo.
 * Recorrer el array para calcular el sueldo percibido durante la semana.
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
        <title>Ejercicio 15</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        echo("<h2>Array normal</h2>");
        
        // Array indexado con el sueldo percibido cada dia de la semana
        $aSueldosPercibidos=[25,30,35,20,15,40,50];
        // Array asociativo con el dia de la semana como clave y el sueldo como valor
        $aSueldosPercibidosAsociativo = [
        "Lunes" => 50,
        "Martes" => 60,
        "Miercoles" => 55,
        "Jueves" => 56,
        "Viernes" => 20,
        "Sabado" => 40,
        "Domingo" => 10];
        $fSueldoSemanal = 0.0; // Acumulador del sueldo semanal del array indexado
        $fSueldoSemanalNuevo = 0.0; // Acumulador del sueldo semanal del array asociativo

        foreach ($aSueldosPercibidos as $sueldo) {
            $fSueldoSemanal+=$sueldo;
        }

        echo("El valor percibido es una semana es: ".$fSueldoSemanal."€");

        echo("<hr>");

        echo("<h2>Array asociativo</h2>");

        foreach ($aSueldosPercibidosAsociativo as $dia => $sueldo) {
            echo("El <strong>".$dia."</strong> ha ganado: ".$sueldo."<br>");
            $fSueldoSemanalNuevo += $sueldo;
        }

        echo("<br>");

        echo("El valor total percibido es una semana es: ".$fSueldoSemanalNuevo."€");
        ?>
    </body>
</html>
