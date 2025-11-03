<?php


session_start();

if($_SESSION['rol'] == 'visitante'){
    echo "Acceso denegado. No tienes permisos para acceder a esta pagina.";
    exit();
}

?>

<h2>Zona de Usuarios</h2>