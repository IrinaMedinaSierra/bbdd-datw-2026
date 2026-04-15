<?php

namespace modelo;

class Escuela
{
    const NOMBRE_ESCUELA="Mi primer paso en Programación";
    private $direccion;
    private $email;
    private $telefono;

    /* crea una constante llamada CIF y asignale el valor de B1345789, luego lo muestras en el metodo mostrarEscuela() */
    const CIF_NIF="B1345789";

    private $enCurso=true;

    /**
     * @param $direccion
     * @param $email
     * @param $telefono
     */
    public function __construct($direccion, $email, $telefono)
    {
        $this->direccion = $direccion;
        $this->email = $email;
        $this->telefono = $telefono;
    }

    /**
     * @return mixed
     */
    public function getDireccion()
    {
        return $this->direccion;
    }

    /**
     * @param mixed $direccion
     */
    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;
    }

    /**
     * @return mixed
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param mixed $email
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }

    /**
     * @return mixed
     */
    public function getTelefono()
    {
        return $this->telefono;
    }

    /**
     * @param mixed $telefono
     */
    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    /**
     * @return bool
     */
    public function getEnCurso()
    {
        return $this->enCurso;
    }

    /**
     * @param bool $enCurso
     */
    public function setEnCurso($enCurso)
    {
        $this->enCurso = $enCurso;
    }

    public function mostrarEscuela(Escuela $escuela)
    {
        echo "Dirección: $escuela->direccion<br>
        Email: $escuela->email<br>
        Telefono: $escuela->telefono<br>";
        if ($escuela->enCurso) { //sino me muestra 0 false o 1 para true
            echo "Abierto: Si<br>";
        } else {
            echo "Abierto: No<br>";
        }
        echo "CIF/NIF: ".self::CIF_NIF."<br>";
    }
}
