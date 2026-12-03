<?php
/**
 * Ejercicio 21 (Tema 3) - Formulario enviado a Tratamiento.php.
 *
 * Construir un formulario para recoger un cuestionario realizado a una persona y enviarlo
 * a una página Tratamiento.php para que muestre las preguntas y las respuestas recogidas.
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
        <title>Ejercicio 21</title>
    </head>
    <body>
        <?php
        echo "<a href='../indexProyectoTema3.php'>⬅ Volver al inicio</a><br>";

        date_default_timezone_set('Europe/Madrid');
        $dFechaActual = new DateTime(); // Fecha y hora actual
        ?>
        <form name="formularioProductos" action="Tratamiento.php" method="post">

            <label for="nombre">Nombre del alumno: </label>
            <input type="text" name="nombre" id="nombre" value="<?php echo (isset($_REQUEST['nombre'])?$_REQUEST['nombre']:'Juan'); ?>">
            <br>
            <label for="sueldo">Sueldo del alumno: </label>
            <input type="text" name="sueldo" id="sueldo" value="<?php echo (isset($_REQUEST['sueldo'])?$_REQUEST['sueldo']:'25'); ?>">
            <br>
            <label for="fechaAlta">Fecha del alta del alumno: </label>
            <input type="date" name="fechaAlta" id="fechaAlta" value="<?php echo (isset($_REQUEST['fecha'])?$_REQUEST['fecha']:''); ?>">
            <br>
            <input type="submit" value="Enviar" />


        </form>

        
    </body>
</html>