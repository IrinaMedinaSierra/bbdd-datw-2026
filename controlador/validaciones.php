<?php
//Funciones que reciben un dato y vas a devolver true o false
//Plantilla que la vas a poder usar en diferentes proyectos
//recibe un texto: nombre,pApellido, sApellido....

function validarTexto($texto){
    // expresion regular
    return preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $texto); //True o False

    // Otra Forma de hacerlo
    /*if (preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $texto)){
        return false;
    }*/
}

/* Validacion DNI */
function validarDNI($dni){
    if (!preg_match('/^[0-9]{8}[A-Za-z]$/', $dni)) {
        return false;
    }
    $dniNumerico = substr($dni, 0, 8);
    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    $resto = $dniNumerico % 23;
    $letraCorrecta = $letras[$resto];
    if ($letraCorrecta == strtoupper(substr($dni, -1))) {// nos aseguramos de que la letra escrita este en mayuscula.
        return true;
    } else {
        return false;
    }
}

/* Validar Codigo Postal */
function validarCodigoPostal($cPostal){
    // 5 digitos, entre 01000 y 52999
    return preg_match('/^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/', $cPostal); // True o False
}

/* Validar Correo */
function validarCorreo($correo){
    return filter_var($correo, FILTER_VALIDATE_EMAIL);
}

/* Validar fecha de nacimiento */
function validarFechaNacimiento($fechaNacimiento){
    // 1. Validar formato (DD-MM-YY)
    $patron = '/^\d{4}-\d{2}-\d{2}$/';
    if(!preg_match($patron, $fechaNacimiento)) {
        return false;
    }

    // 2. Crear objeto DateTime
    $fechaNac = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);
    if(!$fechaNac || $fechaNac->format('Y-m-d') !== $fechaNacimiento) {
        return false; // Fecha inválida (ej: 30-02-2023)
    }

    // 3. Verificar que no sea fecha futura
    $fechaActual = new DateTime();
    if($fechaNac > $fechaActual) {
        return false; // No puede ser fecha futura
    }

    // 4. Calcular edad
    $edad = $fechaActual->diff($fechaNac)->y;

    // 5. Validar rango de edad (entre 18 y 120 años)
    if($edad < 18) {
        return false; // Menor de edad
    }

    if($edad > 120) {
        return false; // Edad no realista
    }
    return true; //Edad Correcta
}

/* Validar Telefono */
function validarTelefono($telefono){
    // Limpiar el teléfono: eliminar +34, espacios, guiones
    $telefonoCompleto = preg_replace('/^\+34/', '', $telefono);
    $telefonoCompleto = preg_replace('/[\s-]/', '', $telefonoCompleto);

    // Validar formato español
    if(preg_match('/^[6-9][0-9]{8}$/', $telefonoCompleto)) {
        return true;
    }

    return false;
}

/* Validar archivo */
function validarArchivo($archivo){
    $tiposArchivos=["image/jpeg", "image/png", "application/pdf"];
    $tamanioMaximo =5000000;//5mbs

    return in_array($archivo["type"], $tiposArchivos) && $archivo["size"] <= $tamanioMaximo;
}

//Validar numerico

function validarNumerico($numero)
{
    return is_numeric($numero);
}