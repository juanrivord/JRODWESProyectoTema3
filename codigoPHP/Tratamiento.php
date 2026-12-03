<?php
/**
 * Ejercicio 21 (Tema 3) - Tratamiento del formulario.
 *
 * Pagina de tratamiento del formulario del ejercicio 21: recoge el nombre, el sueldo
 * y la fecha de alta enviados y los muestra por pantalla.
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
        <title>Tratamiento ejercicio 21</title>
    </head>
    <body>
        <?php
        echo "<a href='ejercicio21.php'>⬅ Volver al formulario</a><br>";

        $sNombre = $_REQUEST['nombre'];  // Nombre recogido del formulario
        $iSueldo = $_REQUEST['sueldo']; // Sueldo recogido del formulario
        $dFechaAlta = $_REQUEST['fechaAlta']; // Fecha de alta recogida del formulario

        print "Nombre: ".$sNombre;
        echo("<br>");
        print "Sueldo: ".$iSueldo;
        echo("<br>");
        print "Fecha de Alta: ".$dFechaAlta;
        ?>

        
    </body>
</html>