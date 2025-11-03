<?php
include("conexion.php");

// Obtener solo eventos activos
$result = $conexion->query("SELECT * FROM eventos WHERE estado='activo'");

if(!$result) {
    die("Error en la consulta: " . $conexion->error);
}

$eventos = [];
while($row = $result->fetch_assoc()) {
    $eventos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Eventos Disponibles</title>
</head>
<body>

<h2>Eventos Disponibles</h2>
<a href="logout.php">Cerrar Sesión</a>

<?php if(!empty($eventos)): ?>
    <?php foreach($eventos as $ev): ?>
        <div style="border:1px solid #000; padding:10px; margin:5px; width:250px; display:inline-block; vertical-align:top;">
            <img src="<?= !empty($ev['imagen']) ? $ev['imagen'] : 'img/placeholder.png'; ?>" 
                 style="width:100%; height:150px; object-fit:cover;" 
                 alt="<?= $ev['nombre']; ?>">
            <h3><?= $ev['nombre']; ?></h3>
            <p><?= substr($ev['descripcion'],0,120); ?>...</p>
            <p>Precio: Q<?= number_format($ev['precio'],2); ?></p>
            <p>Estado: <?= $ev['estado']; ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No hay eventos disponibles en este momento.</p>
<?php endif; ?>

</body>
</html>
