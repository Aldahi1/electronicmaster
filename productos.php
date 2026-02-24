<?php
include 'conexion.php';
$resultado = $conexion->query("SELECT * FROM productos");
?>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Precio</th>
    <th>Stock</th>
</tr>

<?php while($p = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?= $p['nombre'] ?></td>
    <td>$<?= $p['precio'] ?></td>
    <td><?= $p['stock'] ?></td>
</tr>
<?php } ?>
</table>
