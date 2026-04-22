<?php
namespace modelo;
include_once "Persona.php";

class Profesor extends Persona
{
    private $idProfesor;
    private $sueldo;
    private $asignatura;
    private static $idContador=0;
    /**
     * @param $sueldo
     * @param $asignatura
     * @param $nombre
     * @param $apellido
     */
    public function __construct($sueldo, $asignatura,$nombre,$apellido)
    {
        parent::__contruct($nombre,$apellido);
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->idProfesor = ++self::$idContador;
        $this->sueldo = $sueldo;
        $this->asignatura = $asignatura;
    }

    /**
     * @return mixed
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * @param mixed $idProfesor
     */
    public function setIdProfesor($idProfesor)
    {
        $this->idProfesor = $idProfesor;
    }

    /**
     * @return mixed
     */
    public function getSueldo()
    {
        return $this->sueldo;
    }

    /**
     * @param mixed $sueldo
     */
    public function setSueldo($sueldo)
    {
        $this->sueldo = $sueldo;
    }

    /**
     * @return mixed
     */
    public function getAsignatura()
    {
        return $this->asignatura;
    }

    /**
     * @param mixed $asignatura
     */
    public function setAsignatura($asignatura)
    {
        $this->asignatura = $asignatura;
    }


    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellido()
    {
       return $this->apellido;
    }

    public function setNombre($nombre)
    {
        $this->nombre=$nombre;
    }

    public function setApellido($apellido)
    {
        $this->apellido=$apellido;
    }

    public function mostrarProfesor(Profesor $profesor){
        echo "<hr>Datos del profesor:<br>
        Nombre: $profesor->nombre<br>
        Apellido: $profesor->apellido<br>
        Sueldo: $profesor->sueldo<br>
        Asignatura: $profesor->asignatura<br>
        ID: $profesor->idProfesor<br>";
    }
}

//1. crear un index en html y dos formularios, en vistas, uno para profesor y otro a alumnos con los campos de la clase excepto el ID
//2. crear el controlador, y leer los datos del formulario del alumno, en el controladorAlumnos.php y leer los datos del profesor en controladorProfesor.php
//crear objeto, y ..... mañana!
