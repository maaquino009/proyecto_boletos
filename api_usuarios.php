<?php
require "conexion.php";

$method = $_SERVER["REQUEST_METHOD"];

// GET usuarios
if ($method == "GET") {
    $sql = "SELECT id_usuario, username, name, rol FROM usuarios";
    $result = $conexion->query($sql);
    $usuarios = [];
    while ($fila = $result->fetch_assoc()) {
        $usuarios[] = $fila;
    }
    echo json_encode($usuarios);
}

// POST crear usuario
elseif ($method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    $username = $data["username"];
    $password = $data["password"];
    $name = $data["name"];
    $rol = $data["rol"];

    $sql = "INSERT INTO usuarios(username,password,name,rol) VALUES('$username','$password','$name','$rol')";
    if ($conexion->query($sql)) {
        echo json_encode(["mensaje" => "Usuario creado"]);
    } else {
        echo json_encode(["error" => "Error al crear"]);
    }
}

// PUT actualizar usuario
elseif ($method == "PUT") {
    $data = json_decode(file_get_contents("php://input"), true);

    $id = $data["id_usuario"];
    $name = $data["name"];
    $rol = $data["rol"];

    $sql = "UPDATE usuarios SET name='$name', rol='$rol' WHERE id_usuario=$id";
    echo $conexion->query($sql) ? 
        json_encode(["mensaje" => "Actualizado"]) :
        json_encode(["error" => "Error al actualizar"]);
}

// DELETE usuario
elseif ($method == "DELETE") {
    if (!isset($_GET["id"])) {
        echo json_encode(["error" => "Falta id"]);
        exit();
    }
    $id = $_GET["id"];
    $sql = "DELETE FROM usuarios WHERE id_usuario=$id";
    echo $conexion->query($sql) ?
        json_encode(["mensaje" => "Eliminado"]) :
        json_encode(["error" => "Error al eliminar"]);
}
?>
