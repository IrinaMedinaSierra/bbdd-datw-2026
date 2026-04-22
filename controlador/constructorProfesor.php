<?php

use modelo\Profesor;

include_once "validaciones.php";

$nombre = trim($_REQUEST['nombre'] ?? "");
$apellido = trim($_REQUEST['apellido'] ?? "");
$sueldo = trim($_REQUEST['sueldo'] ?? "");
$asignatura = trim($_REQUEST['asignatura'] ?? "");
$flag=true;

$errores = [];

if (!validarTexto($nombre)) {
    $errores[] = "El nombre no es valido";
    $flag=false;
}

if (!validarTexto($apellido)) {
    $errores[] = "El apellido no es valido";
    $flag=false;
}

if (!is_numeric($sueldo) || $sueldo < 0) {
    $errores[] = "El sueldo no es valido";
    $flag=false;
}

if (!validarTexto($asignatura)) {
    $errores[] = "La asignatura no es valida";
    $flag=false;
}


if($flag){
    //mensaje correcto
    //siguiente paso-> crear el objeto->guardar en BBDD
    include_once "../modelo/Profesor.php";
    $unprofesor= new Profesor(1900,"Desarrollo Web","Kike","Moreno");
    header("Location: ../vista/formularioProfesor.php?mensajeCorrecto=" . urlencode("Profesor guardado correctamente con el ID= ".$unprofesor->getIDProfesor()));
    exit;
}else{
    //mensaje error
    $mensajeError = implode(". ", $errores);
    header("Location: ../vista/mostrarMsg.php?mensajeError=" . urlencode($mensajeError));
    exit;
}


