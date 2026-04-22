<?php
use modelo\Alumno;
include_once "validaciones.php";
include_once "../modelo/Alumno.php";
$pdo = include_once "../servicios/conexion.php";

$nombre = trim($_REQUEST['nombre'] ?? "");
$apellido = trim($_REQUEST['apellido'] ?? "");
$edad = trim($_REQUEST['edad'] ?? "");
$curso = trim($_REQUEST['curso'] ?? "");

$errores = [];
$flag=true;
if (!validarTexto($nombre)) {
    $errores[] = "El nombre no es valido";
    $flag=false;
}

if (!validarTexto($apellido)) {
    $errores[] = "El apellido no es valido";
    $flag=false;
}

if (!is_numeric($edad) || $edad <= 0) {
    $errores[] = "La edad no es valida";
    $flag=false;
}

if ($curso === "") {
    $errores[] = "El curso no es valido";
    $flag=false;
}


/***********************/
    if ($flag) {
        $unAlumno = new Alumno($nombre, $apellido, $edad, $curso);

        try {
            $stmt = $pdo->prepare("INSERT INTO alumno (nombre, apellido, edad, curso) 
                               VALUES (:nombre, :apellido, :edad, :curso)");

            $stmt->bindValue(':nombre', $unAlumno->getNombre());
            $stmt->bindValue(':apellido', $unAlumno->getApellido());
            $stmt->bindValue(':edad', $unAlumno->getEdad());
            $stmt->bindValue(':curso', $unAlumno->getCurso());

            $stmt->execute();

            header("Location: ../vista/formularioAlumnos.php?mensajeCorrecto=" . urlencode("Alumno guardado correctamente"));
            $stmt->closeCursor(); //cerrar la conexion
            exit;
        } catch (PDOException $e) {
            $mensajeError = $e->getMessage();
            header("Location: ../vista/mostrarMsg.php?mensajeError=" . urlencode($mensajeError));
            exit;
        }
        /******************/
}else{
    $mensajeError = implode(". ", $errores);
    header("Location: ../vista/mostrarMsg.php?mensajeError=" . urlencode($mensajeError));
    exit;
}

