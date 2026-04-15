<?php

namespace modelo;

abstract class Persona
{
    protected $nombre;
    protected $apellido;

    
    public abstract function getNombre();
    public abstract function getApellido();

    public abstract function setNombre($nombre);
    public abstract function setApellido($apellido);

    public function __contruct($nombre, $apellido)
    {
    }


}