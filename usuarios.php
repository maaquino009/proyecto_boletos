<?php
session_start();

// Validar rol
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    echo "Acceso Denegado";
    exit();
}

include("conexion.php");

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);

// Eliminar usuario
if($action == "delete" && $id > 0){
    $conexion->query("DELETE FROM usuarios WHERE id_usuario = $id");
    header("Location: usuarios.php");
    exit();
}

// Guardar / editar usuario
if(isset($_POST['save'])){
    $id = intval($_POST['id'] ?? 0);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $rol = $_POST['rol'];

    if($id > 0){
        // Editar
        $conexion->query("UPDATE usuarios 
                          SET username='$username', password='$password', name='$name', rol='$rol' 
                          WHERE id_usuario=$id");
    } else {
        // Crear nuevo usuario
        $conexion->query("INSERT INTO usuarios (username, password, name, rol) 
                          VALUES ('$username', '$password', '$name', '$rol')");
    }

    header("Location: usuarios.php");
    exit();
}

// Editar usuario
$editData = null;
if($action == "edit" && $id > 0){
    $result = $conexion->query("SELECT * FROM usuarios WHERE id_usuario = $id");
    $editData = $result->fetch_assoc();
}

// Listar usuarios
$usuarios = $conexion->query("SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h2>Gestión de Usuarios</h2>
<a href="inicio.php">Volver al Inicio</a>
<hr>

<form method="POST">
    <input type="hidden" name="id" value="<?= $editData['id_usuario'] ?? ''; ?>">

    <label>Username:</label>
    <input type="text" name="username" value="<?= $editData['username'] ?? ''; ?>" required><br>

    <label>Password:</label>
    <input type="password" name="password" value="<?= $editData['password'] ?? ''; ?>" required><br>

    <label>Nombre:</label>
    <input type="text" name="name" value="<?= $editData['name'] ?? ''; ?>" required><br>

    <label>Rol:</label>
    <select name="rol">
        <option value="admin" <?= ($editData['rol'] ?? '')=="admin" ? "selected" : "" ?>>Admin</option>
        <option value="usuario" <?= ($editData['rol'] ?? '')=="usuario" ? "selected" : "" ?>>Usuario</option>
        <option value="visitante" <?= ($editData['rol'] ?? '')=="visitante" ? "selected" : "" ?>>Visitante</option>
    </select><br><br>

    <button type="submit" name="save">Guardar</button>
</form>

<hr>

<h3>Lista de Usuarios</h3>
<table border="1">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Nombre</th>
    <th>Rol</th>
    <th>Acciones</th>
</tr>

<?php while($u = $usuarios->fetch_assoc()){ ?>
<tr>
    <td><?= $u['id_usuario']; ?></td>
    <td><?= $u['username']; ?></td>
    <td><?= $u['name']; ?></td>
    <td><?= $u['rol']; ?></td>
    <td>
        <a href="usuarios.php?action=edit&id=<?= $u['id_usuario']; ?>">Editar</a>
        <a href="usuarios.php?action=delete&id=<?= $u['id_usuario']; ?>" onclick="return confirm('¿Eliminar usuario?');">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
