<?php
session_start();

// Validar acceso (admin y usuario)
if(!isset($_SESSION['rol']) || ($_SESSION['rol'] != 'admin' && $_SESSION['rol'] != 'usuario')){
    echo "Acceso denegado";
    exit();
}

include("conexion.php");

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);

// ====== Eliminar ticket ======
if($action == "delete" && $_SESSION['rol'] == 'admin') {
    $conexion->query("DELETE FROM tickets WHERE id_ticket = $id");
    header("Location: tickets.php");
    exit();
}

// ====== Guardar o actualizar ticket ======
if(isset($_POST['save'])) {
    $id_evento = $_POST['id_evento'];
    $id_usuario = $_SESSION['rol'] == 'admin' ? $_POST['id_usuario'] : $_SESSION['id_usuario'];
    $cantidad = $_POST['cantidad'];

    // Obtener precio del evento
    $precio = $conexion->query("SELECT precio FROM eventos WHERE id_evento=$id_evento")->fetch_assoc()['precio'];
    $total = $precio * $cantidad;

    if($_POST['id_ticket'] != '') {
        // Editar
        $id = $_POST['id_ticket'];
        $conexion->query("UPDATE tickets 
                          SET id_evento='$id_evento', id_usuario='$id_usuario', cantidad='$cantidad', total='$total'
                          WHERE id_ticket=$id");
    } else {
        // Insertar
        $conexion->query("INSERT INTO tickets (id_evento, id_usuario, cantidad, total) 
                          VALUES ('$id_evento', '$id_usuario', '$cantidad', '$total')");
    }

    header("Location: tickets.php");
    exit();
}

// ====== Obtener datos para editar ======
$editData = null;
if($action == "edit" && $id > 0) {
    $editData = $conexion->query("SELECT * FROM tickets WHERE id_ticket = $id")->fetch_assoc();
}

// ====== Listar tickets ======
if($_SESSION['rol'] == 'admin') {
    $tickets = $conexion->query("
        SELECT t.*, e.nombre AS evento, u.username AS usuario
        FROM tickets t
        JOIN eventos e ON t.id_evento = e.id_evento
        JOIN usuarios u ON t.id_usuario = u.id_usuario
    ");
} else {
    $uid = $_SESSION['id_usuario'];
    $tickets = $conexion->query("
        SELECT t.*, e.nombre AS evento
        FROM tickets t
        JOIN eventos e ON t.id_evento = e.id_evento
        WHERE t.id_usuario = $uid
    ");
}

$eventos = $conexion->query("SELECT * FROM eventos");
$usuarios = $conexion->query("SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Tickets</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h2>Gestión de Tickets</h2>
<a href="inicio.php">Volver</a>
<hr>

<form method="POST">
    <input type="hidden" name="id_ticket" value="<?= $editData['id_ticket'] ?? ''; ?>">

    <label>Evento:</label>
    <select name="id_evento" required>
        <?php while($e = $eventos->fetch_assoc()) { ?>
            <option value="<?= $e['id_evento']; ?>" <?= (isset($editData) && $editData['id_evento']==$e['id_evento'])?'selected':''; ?>>
                <?= $e['nombre']; ?>
            </option>
        <?php } ?>
    </select><br>

    <!-- Solo admin selecciona usuario, usuario normal usa el suyo -->
    <?php if($_SESSION['rol'] == 'admin') { ?>
        <label>Usuario:</label>
        <select name="id_usuario" required>
            <?php while($u = $usuarios->fetch_assoc()) { ?>
                <option value="<?= $u['id_usuario']; ?>" <?= (isset($editData) && $editData['id_usuario']==$u['id_usuario'])?'selected':''; ?>>
                    <?= $u['username']; ?>
                </option>
            <?php } ?>
        </select><br>
    <?php } ?>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" value="<?= $editData['cantidad'] ?? 1; ?>" required><br><br>

    <button type="submit" name="save">Guardar</button>
</form>

<hr>

<h3>Lista de Tickets</h3>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Evento</th>
    <th>Cantidad</th>
    <th>Total</th>
    <th>Usuario</th>
    <th>Acciones</th>
</tr>

<?php while($t = $tickets->fetch_assoc()) { ?>
<tr>
    <td><?= $t['id_ticket']; ?></td>
    <td><?= $t['evento']; ?></td>
    <td><?= $t['cantidad']; ?></td>
    <td><?= $t['total']; ?></td>
    <td><?= $t['usuario'] ?? $_SESSION['username']; ?></td>
    <td>
        <a href="tickets.php?action=edit&id=<?= $t['id_ticket']; ?>">Editar</a>
        <?php if($_SESSION['rol'] == 'admin') { ?>
            | <a href="tickets.php?action=delete&id=<?= $t['id_ticket']; ?>" onclick="return confirm('¿Eliminar ticket?');">Eliminar</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
