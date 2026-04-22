<?php
/*
 * La variable $con (nombre de origen de datos) contiene la información sobre la base de datos a la que estás tratando de conectarte. En este caso, se declara que se utilizará MySQL como sistema de gestión de bases de datos (mysql:), que la base de datos se encuentra en el servidor local (host=localhost), que el nombre de la base de datos es 'mi_bd' (dbname=mi_bd) y que se está utilizando UTF-8 como conjunto de caracteres (charset=utf8mb4).
 * */
$con = 'mysql:host=localhost;dbname=escuela;charset=utf8mb4';
/*Definimos un bloque try-catch. Esta es una manera de manejar posibles errores o excepciones. El código dentro del bloque try se ejecuta y si ocurre una excepción, se detiene la ejecución y se pasa al bloque catch.
 */
try {
    /*
     * Aquí se intenta realizar la conexión a la base de datos. new PDO(...) genera un nuevo objeto PDO que establecerá la conexión a la base de datos. Utiliza la información del DSN que ya proporcionamos y 'root' es el nombre de usuario para la base de datos y '' es la contraseña de la base de datos (la cual está vacía en este caso).
     * */
    $pdo = new PDO($con, 'root', '');
    /*
      * Esto es para manejar errores. PDO::ATTR_ERRMODE es un atributo de manejo de errores. PDO::ERRMODE_EXCEPTION le dice al manejador que se deben lanzar excepciones cuando ocurra un error.*/

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /* Esto determina cómo se deben "recuperar" los datos de la base de datos. PDO::FETCH_ASSOC significa que al recuperar datos, estos serán almacenados en una matriz asociativa.*/
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
   /* Después del bloque try tenemos un bloque catch. Este bloque se ejecutará si hay un error en el bloque try. $e será una instancia de la excepción generada, que en este caso será PDOException.*/

    return $pdo;
} catch (PDOException $e) {
/*
 * Aquí simplemente tenemos una declaración de salida (echo) que imprime un mensaje de error, si es que se genera alguno.
 */
    echo 'Error: ' . $e->getMessage();
}