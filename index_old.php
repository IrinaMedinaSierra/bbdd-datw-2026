<?php

use modelo\Alumno;
use modelo\Escuela;

require_once "modelo/Alumno.php";
require_once "modelo/Escuela.php";
$grupoAlumnos=[];

$grupoAlumnos[]=new Alumno("Pedro","Ortiz",24,"DATW");
$grupoAlumnos[]=new Alumno("Santi","Jimenez",27,"PSI");
$grupoAlumnos[]=new Alumno("Maria","Mendez",28,"PSI");
$grupoAlumnos[]=new Alumno("Juan","Martinez",29,"DATW");
$grupoAlumnos[]=new Alumno("José María","Cañas",21,"DATW");

//recorrer el array
foreach ($grupoAlumnos as $unAlumno) {
    echo $unAlumno->mostrarAlumno($unAlumno);
}
echo "<br><hr>******LLamando directamente el Contador desde el index ******<br>";
//Los metodos y los atributos estaticos se llaman desde la Clase
echo "Contador de la Clase= ". Alumno::getIdContador(); //se llama la clase no un objeto
echo "<hr>";
$miEscuela=new Escuela("Calle Campo,81","info@ceat.es","926807080");
echo Escuela::NOMBRE_ESCUELA; //estoy mostrando el valor de la constante llamando la clase
echo "<hr>";
$miEscuela->mostrarEscuela($miEscuela);
$miEscuela->setDireccion("Calle Campo,83");
$miEscuela->mostrarEscuela($miEscuela);
//Ejemplo de acceder a un valor de un objeto no inicializado en el contructor
//ej: si estamos en agosto y la escuela esta cerrada
echo "<hr>";
//setter para cambiar o insertar un valor de un atributo del objeto
//getter para mostrar el valor de un atributo del objeto
$miEscuela->setEnCurso(false);
$miEscuela->mostrarEscuela($miEscuela);


