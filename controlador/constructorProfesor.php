<?php

use modelo\Profesor;

include_once "validaciones.php";
$pdo = include_once "../servicios/conexion.php";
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
    $unprofesor= new Profesor($sueldo,$asignatura,$nombre,$apellido);
    try {
        $stmt = $pdo->prepare("INSERT INTO profesor (nombre_p, apellido_p, sueldo_p,asignatura_p) VALUES(:nombre, :apellido, :sueldo, :asignatura)");


        $stmt->bindValue(':nombre', $unprofesor->getNombre());
        $stmt->bindValue(':apellido', $unprofesor->getApellido());
        $stmt->bindValue(':sueldo', $unprofesor->getSueldo());
        $stmt->bindValue(':asignatura', $unprofesor->getAsignatura());

        $stmt->execute();

        header("Location: ../vista/formularioProfesor.php?mensajeCorrecto=" . urlencode("Profesor guardado correctamente"));
        $stmt->closeCursor(); //cerrar la conexion
        exit;
    } catch (PDOException $e) {
        $mensajeError = $e->getMessage();
        header("Location: ../vista/formularioProfesor.php?mensajeError=" . urlencode($mensajeError));
        exit;
    }
    /******************/
}else{
    //mensaje error
    $mensajeError = implode(". ", $errores);
    header("Location: ../vista/formularioProfesor.php?mensajeError=" . urlencode($mensajeError));
    exit;
}


