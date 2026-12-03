<?php
/**
 * Ejercicio 22 (Tema 3) - Formulario tratado en la misma pagina.
 *
 * Construir un formulario para recoger un cuestionario realizado a una persona y mostrar
 * en la misma página las preguntas y las respuestas recogidas.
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
        <title>Ejercicio 22</title>
    </head>
    <body>
         <?php
                
            // Si el formulario se ha enviado mostramos las respuestas, si no, mostramos el formulario
            if(isset($_REQUEST['submit'])){
                $sNombre = $_REQUEST['nombre']; // Nombre recogido del formulario
                $dFechaNac = $_REQUEST['fecha']; // Fecha de nacimiento recogida del formulario
                $fSueldo= $_REQUEST['sueldo']; // Sueldo mensual recogido del formulario
                print_r('El nombre es: ' . $sNombre);
                echo '<br>';
                print_r('La fecha de nacimiento es: ' . $dFechaNac);
                echo '<br>';
                print_r('El sueldo mensual es: ' . $fSueldo);
                echo '<br>';
                
                    // Contenido con print_r de las variables $_REQUEST
                echo '<p>Contenido de $_RESQUEST: </p>';
                echo '<pre>';
                print_r($_REQUEST);
                echo '</pre>';

                // Contenido con print_r de las variables $_GET
                echo '<p>El contenido de $_GET: </p>';
                echo '<pre>';
                print_r($_GET);
                echo '</pre>';

                // Contenido con print_r de las variables $_POST
                echo '<p>El contenido de $_POST: </p>';
                echo '<pre>';
                print_r($_POST);
                echo '</pre>';
            }else{
        ?>
        
        <form name="input" action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required/>
            <br/>
            <label for="fecha">Fecha de Nacimiento:</label>
            <input type="date" name="fecha" id="fecha" required/>
            <br/>
            <label for="sueldo">Sueldo mensual:</label>
            <input type="number" name="sueldo" min="0" id="sueldo" step="any" required/><br>
            <input type="submit" name="submit" value="Enviar"/>
        </form>
        <?php
            }
        ?>

        
    </body>
</html>