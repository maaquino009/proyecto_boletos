<?php
session_start();

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Bienvenido <?= $_SESSION['username']; ?></h2>
<p>Rol: <?= $_SESSION['rol']; ?></p>

<!-- Menú para Admin -->
<?php if($_SESSION['rol'] == 'admin') { ?>
    <a href="admin.php">Panel Admin</a> |
    <a href="usuarios.php">Administrar Usuarios</a> |
    <a href="eventos.php">Administrar Eventos</a> |
    <a href="ticket.php">Tickets</a>   
    <a href="logout.php">Cerrar Sesión</a>
<?php } ?>

<!-- Menú para Usuario -->
<?php if($_SESSION['rol'] == 'usuario') { ?>
    <a href="eventos.php">Administrar Eventos</a> |
    <a href="logout.php">Cerrar Sesión</a>
<?php } ?>

<!-- Menú para Visitante -->
<?php if($_SESSION['rol'] == 'visitante') { ?>
    <a href="ver_eventos.php">Ver Eventos</a> |
    <a href="logout.php">Cerrar Sesión</a>
<?php } ?>
