<?php
session_start();
if($_SESSION['rol'] != 'admin'){
    echo "Acceso denegado";
    exit();
}
?>

<h2>Panel Administrativo</h2>

<a href="usuarios.php">Gestionar Usuarios</a> |
<a href="eventos.php">Gestionar Eventos</a> |
<a href="logout.php">Cerrar Sesión</a>
