<?php

session_start();
include("conexion.php");

$username = $_POST['username'];
$password = $_POST['password'];


$query = "SELECT * FROM usuarios WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conexion, $query);

if($result -> num_rows >0){
    $fila = $result -> fetch_assoc();
    
    $_SESSION['id_usuario'] = $fila['id_usuario'];
    $_SESSION['username'] = $fila['username'];
    $_SESSION['rol'] = $fila['rol'];

    header("Location: inicio.php");

} else{
    echo "usuario o contraseña incorrecta";
}



?>