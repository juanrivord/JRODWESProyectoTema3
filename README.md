# JRODWESProyectoTema3

Proyecto de la asignatura **Desarrollo Web en Entorno Servidor (DWES)** correspondiente al
**Tema 3: Características del lenguaje PHP**.

Autor: **Juan Rivera Ordoñez**

## Descripción

Colección de ejercicios en PHP que recorren los fundamentos del lenguaje: tipos de datos,
fechas y horas, variables superglobales, arrays y tratamiento y validación de formularios.

Desde la página principal (`indexProyectoTema3.php`) se accede a cada ejercicio con dos opciones:

- **Ejecutar**: lanza el ejercicio.
- **Mostrar código**: muestra el código fuente resaltado.

## Estructura

```
├── indexProyectoTema3.php      # Índice con el listado de ejercicios
├── codigoPHP/                  # Código de los ejercicios (ejercicioXX.php, Tratamiento.php)
├── mostrarcodigo/              # Páginas que muestran el código de cada ejercicio
├── core/
│   └── 231018libreriaValidacion.php   # Librería de validación de formularios
└── webroot/
    ├── css/style.css           # Estilos
    └── images/                 # Imágenes (logo, GitHub)
```

## Ejercicios

| Nº | Contenido |
|----|-----------|
| 00 | "Hola mundo" |
| 01 | Variables de los tipos básicos y formas de mostrarlas (`echo`, `print`, `printf`, `print_r`, `var_dump`) |
| 02 | Variables *heredoc* |
| 03 | Fecha y hora actual formateada en castellano |
| 04 | Fecha y hora actual en Oporto formateada en portugués |
| 05 | Marca de tiempo (*timestamp*) |
| 06 | Operaciones con fechas: fecha y día de la semana dentro de 60 días |
| 07 | Nombre del fichero en ejecución |
| 08 | Dirección IP del cliente |
| 09 | Ruta del fichero en ejecución |
| 10 | Contenido del fichero en ejecución |
| 12 | Variables superglobales con `print_r()` y `foreach()` |
| 15 | Array con el sueldo semanal y cálculo del total |
| 16 | Mismo cálculo usando funciones de arrays |
| 17 | Array de nombres recorrido con distintos métodos |
| 18 | Mismo recorrido usando funciones (`array_walk`) |
| 21 | Cuestionario enviado a `Tratamiento.php` |
| 22 | Cuestionario procesado en la misma página |
| 23 | Cuestionario con validación y mensajes de error |
| 24 | Cuestionario con validación que conserva las respuestas correctas |

Los ejercicios opcionales o pendientes (11, 13, 14, 19, 20, 25 y 26) aparecen como *Bloqueado* en el índice.

## Requisitos

- Servidor web con **PHP 7.0** o superior.
- Extensión **mbstring** (la usa la librería de validación).

## Uso

1. Copiar el proyecto en el directorio público del servidor web (por ejemplo, `htdocs` o `/var/www/html`).
2. Abrir `indexProyectoTema3.php` en el navegador.

## Ramas

- `master`: versión estable del proyecto.
- `developerJRO`: rama de desarrollo.
