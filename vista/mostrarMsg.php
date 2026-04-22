<?php

if (!empty($_GET['mensajeCorrecto'])) {
    echo $_GET["mensajeCorrecto"];
} else if (!empty($_GET['mensajeError'])) {
    echo $_GET["mensajeError"];
}


