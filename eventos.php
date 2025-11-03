<?php
session_start();

// Solo admin y usuario pueden entrar
if(!isset($_SESSION['rol']) || ($_SESSION['rol'] != 'admin' && $_SESSION['rol'] != 'usuario')){
    echo "Acceso denegado";
    exit();
}

include("conexion.php");

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ====== Eliminar evento ======
if($action == "delete" && $_SESSION['rol'] == 'admin') {
    $conexion->query("DELETE FROM eventos WHERE id_evento = $id");
    header("Location: eventos.php");
    exit();
}

// ====== Guardar o actualizar evento ======
if(isset($_POST['save'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'];

    if($_POST['id_evento'] != '') {
        // Editar
        $id = $_POST['id_evento'];
        $conexion->query("UPDATE eventos 
                          SET nombre='$nombre', descripcion='$descripcion', precio='$precio', estado='$estado'
                          WHERE id_evento=$id");
    } else {
        // Insertar
        $conexion->query("INSERT INTO eventos (nombre, descripcion, precio, estado) 
                          VALUES ('$nombre','$descripcion','$precio','$estado')");
    }

    header("Location: eventos.php");
    exit();
}

// ====== Obtener datos para editar ======
$editData = null;
if($action == "edit" && $id > 0) {
    $result = $conexion->query("SELECT * FROM eventos WHERE id_evento = $id");
    $editData = $result->fetch_assoc();
}

// ====== Listar eventos ======
$eventos = $conexion->query("SELECT * FROM eventos ORDER BY id_evento DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Eventos</title>
</head>
<body>

<h2>Gestión de Eventos</h2>
<a href="inicio.php">Volver</a>
<hr>

<form method="POST">
    <input type="hidden" name="id_evento" value="<?= $editData['id_evento'] ?? ''; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $editData['nombre'] ?? ''; ?>" required><br>

    <label>Descripción:</label>
    <textarea name="descripcion" required><?= $editData['descripcion'] ?? ''; ?></textarea><br>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?= $editData['precio'] ?? ''; ?>" required><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="activo" <?= (isset($editData) && $editData['estado']=="activo")?"selected":""; ?>>Activo</option>
        <option value="inactivo" <?= (isset($editData) && $editData['estado']=="inactivo")?"selected":""; ?>>Inactivo</option>
    </select><br><br>

    <button type="submit" name="save">Guardar</button>
</form>

<hr>

<h3>Lista de Eventos</h3>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Descripción</th>
    <th>Precio</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($e = $eventos->fetch_assoc()) { ?>
<tr>
    <td><?= $e['id_evento']; ?></td>
    <td><?= $e['nombre']; ?></td>
    <td><?= $e['descripcion']; ?></td>
    <td><?= number_format($e['precio'],2); ?></td>
    <td><?= $e['estado']; ?></td>
    <td>
        <a href="eventos.php?action=edit&id=<?= $e['id_evento']; ?>">Editar</a>
        <?php if($_SESSION['rol'] == 'admin') { ?>
            | <a href="eventos.php?action=delete&id=<?= $e['id_evento']; ?>" onclick="return confirm('¿Eliminar evento?');">Eliminar</a>
        <?php } ?>
        | <a href="tickets.php?action=add&id_evento=<?= $e['id_evento']; ?>">Comprar</a>
    </td>
</tr>
<?php } ?>
</table>

<hr>

<h3>Vista de Tarjetas</h3>
<?php
$eventos->data_seek(0); // Resetear puntero para recorrer otra vez
while($ev = $eventos->fetch_assoc()) {
?>
<div style="border:1px solid #000; padding:10px; margin:5px; display:inline-block; width:250px; vertical-align:top;">
    <img src="<?= !empty($ev['imagen']) ? $ev['imagen'] : 'img/placeholder.png' ?>" alt="<?= $ev['nombre']; ?>" style="width:100%; height:150px; object-fit:cover;">
    <h3><?= $ev['nombre']; ?></h3>
    <p><?= substr($ev['descripcion'],0,120) ?>...</p>
    <p>Precio: Q<?= number_format($ev['precio'],2) ?></p>
    <p>Estado: <?= $ev['estado'] ?></p>
    <p>
        <a href="eventos.php?action=edit&id=<?= $ev['id_evento']; ?>">Editar</a>
        <?php if($_SESSION['rol']=='admin'){ ?>
            | <a href="eventos.php?action=delete&id=<?= $ev['id_evento']; ?>" onclick="return confirm('¿Eliminar evento?');">Eliminar</a>
        <?php } ?>
        | <a href="tickets.php?action=add&id=<?= $ev['id_evento']; ?>">Comprar</a>
    </p>
</div>
<?php } ?>

</body>
</html>
