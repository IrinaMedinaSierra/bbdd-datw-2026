<?php

namespace modelo;

class Alumno
{
 private $nombre;
 private $apellido;
 private $edad;
 private $curso;

 private static $idContador=0;
 private $idAlumno;

    /**
     * @param $nombre
     * @param $apellido
     * @param $edad
     * @param $curso
     */
    public function __construct($nombre, $apellido, $edad, $curso)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
        $this->curso = $curso;
        $this->idAlumno = ++self::$idContador;
    }

    /**
     * @return mixed
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param mixed $nombre
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    /**
     * @return mixed
     */
    public function getCurso()
    {
        return $this->curso;
    }

    /**
     * @param mixed $curso
     */
    public function setCurso($curso)
    {
        $this->curso = $curso;
    }

    /**
     * @return mixed
     */
    public function getApellido()
    {
        return $this->apellido;
    }

    /**
     * @param mixed $apellido
     */
    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    /**
     * @return mixed
     */
    public function getEdad()
    {
        return $this->edad;
    }

    /**
     * @param mixed $edad
     */
    public function setEdad($edad)
    {
        $this->edad = $edad;
    }

    /**
     * @return int
     */
    public static function getIdContador()
    {
        return self::$idContador;
    }

    /**
     * @return int
     */
    public function getIdAlumno()
    {
        return $this->idAlumno;
    }


    public function mostrarAlumno(Alumno $alumno){
        echo "ID: $alumno->idAlumno <br>
        Nombre: $alumno->nombre<br>
        Apellido: $alumno->apellido<br>
        Edad: $alumno->edad<br>
        Curso: $alumno->curso<br>";
        echo "<hr>";
        echo "El id de la clase va por el ".self::$idContador."<hr>";
    }
}