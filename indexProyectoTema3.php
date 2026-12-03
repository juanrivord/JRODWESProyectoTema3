<?php
/**
 * Proyecto Tema 3 - Indice de ejercicios.
 *
 * Indice de los ejercicios del Tema 3 (Caracteristicas del lenguaje PHP) con enlaces
 * para ejecutar cada ejercicio y para mostrar su codigo fuente.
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
    <title>DWES. Juan Rivera Ordoñez</title>
    <link rel="stylesheet" href="./webroot/css/style.css">
    <script src="./webroot/script/script.js"></script>
</head>

<body>
    <header id="inicio">
        <img src="./webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
        <h1>TEMA 3: Caracteristicas del lenguaje PHP</h1>
    </header>
    <main>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre de la práctica</th>
                    <th>Ejecutar</th>
                    <th>Código Fuente</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td>0</td>
                    <td>Ejercicio "Hola mundo"</td>
                    <td><a href="./codigoPHP/ejercicio00.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio00.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Inicializar variables de los distintos tipos de datos básicos y mostrar los datos por pantalla</td>
                    <td><a href="./codigoPHP/ejercicio01.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio01.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Inicializar y mostrar una variable heredoc</td>
                    <td><a href="./codigoPHP/ejercicio02.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio02.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Mostrar en tu página index la fecha y hora actual formateada en castellano</td>
                    <td><a href="./codigoPHP/ejercicio03.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio03.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Ejercicio mostrar en tu página index la fecha y hora actual en Oporto formateada en portugués</td>
                    <td><a href="./codigoPHP/ejercicio04.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio04.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Inicializar y mostrar una variable que tiene una marca de tiempo (timestamp)</td>
                    <td><a href="./codigoPHP/ejercicio05.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio05.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Operar con fechas: calcular la fecha y el día de la semana de dentro de 60 días.</td>
                    <td><a href="./codigoPHP/ejercicio06.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio06.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Mostrar el nombre del fichero que se está ejecutando.</td>
                    <td><a href="./codigoPHP/ejercicio07.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio07.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Mostrar la dirección IP del equipo desde el que estás accediendo.</td>
                    <td><a href="./codigoPHP/ejercicio08.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio08.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Mostrar el path donde se encuentra el fichero que se está ejecutando.</td>
                    <td><a href="./codigoPHP/ejercicio09.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio09.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Mostrar el contenido del fichero que se está ejecutando.</td>
                    <td><a href="./codigoPHP/ejercicio10.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio10.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>Mostrar el documento PHPDoc del proyecto que se está ejecutando generado con PHP Documentor o ApiGen. (avanzado-opcional)</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Mostrar el contenido de las variables superglobales (utilizando print_r() y foreach()).</td>
                    <td><a href="./codigoPHP/ejercicio12.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio12.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Crear una función que cuente el número de visitas a la página actual desde una fecha concreta. (avanzado-opcional)</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Crear tu propia librería de funciones y estudiar la forma de usarla en el entorno de desarrollo y en el de explotación.</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Crear e inicializar un array con el sueldo percibido de lunes a domingo. Recorrer el array para calcular el sueldo percibido durante la semana.</td>
                    <td><a href="./codigoPHP/ejercicio15.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio15.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Recorrer el array anterior utilizando funciones para obtener el mismo resultado.</td>
                    <td><a href="./codigoPHP/ejercicio16.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio16.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Inicializar y recorrer con diferentes metodos un array de nombres de personas.</td>
                    <td><a href="./codigoPHP/ejercicio17.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio17.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Recorrer el array anterior utilizando funciones para obtener el mismo resultado.</td>
                    <td><a href="./codigoPHP/ejercicio18.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio18.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>19</td>
                    <td>Construir una librería de funciones de validación de campos de formularios.</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>20</td>
                    <td>Convertir la LibreriaValidacionFormularios.php en una clase ValidacionFormularios.php.</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>21</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y enviarlo a una página Tratamiento.php para que muestre las preguntas y las respuestas recogidas.</td>
                    <td><a href="./codigoPHP/ejercicio21.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio21.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>22</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y mostrar en la misma página las preguntas y las respuestas recogidas.</td>
                    <td><a href="./codigoPHP/ejercicio22.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio22.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>23</td>
                    <td>Idem 22. En el caso de que alguna respuesta esté vacía o errónea volverá a salir el formulario con el mensaje correspondiente.</td>
                    <td><a href="./codigoPHP/ejercicio23.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio23.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>24</td>
                    <td>Idem 23. Pero las respuestas que habíamos tecleado correctamente aparecerán en el formulario y no tendremos que volver a teclearlas.</td>
                    <td><a href="./codigoPHP/ejercicio24.php" class="btn btn-ejecutar">Ejecutar</a></td>
                    <td><a href="./mostrarcodigo/muestraEjercicio24.php" class="btn btn-codigo">Mostrar código</a></td>
                </tr>
                <tr>
                    <td>25</td>
                    <td>Trabajar en PlantillaFormulario.php mi plantilla para hacer formularios como churros.</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>26</td>
                    <td>Probar la plantilla anterior desarrollando un formulario que recoja la temperatura y la presión atmosférica en una serie de fechas y genere un informe.</td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
            </tbody>
            
        </table>
        
    </main>
    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <p><a href="https://github.com/juanrivord/JRODWESProyectoTema3"><img src="./webroot/images/github.png" alt="Imagen de github"></a></p>
        </address>
    </footer>
</body>
</html>
