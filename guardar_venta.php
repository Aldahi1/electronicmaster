<?php
session_start();
include 'conexion.php';

$usuario_id = $_SESSION['usuario']['id'];
$metodo_pago = $_POST['metodo_pago'];
$productos = $_POST['productos']; // array(id => cantidad)

$total = 0;

foreach ($productos as $id => $cantidad) {
    $res = $conexion->query("SELECT precio FROM productos WHERE id = $id");
    $precio = $res->fetch_assoc()['precio'];
    $total += $precio * $cantidad;
}

$conexion->query("INSERT INTO ventas (usuario_id, total, metodo_pago)
                VALUES ($usuario_id, $total, '$metodo_pago')");

$venta_id = $conexion->insert_id;

foreach ($productos as $id => $cantidad) {
    $res = $conexion->query("SELECT precio FROM productos WHERE id = $id");
    $precio = $res->fetch_assoc()['precio'];
    $subtotal = $precio * $cantidad;

    $conexion->query("INSERT INTO detalle_ventas 
        (venta_id, producto_id, cantidad, precio_unitario, subtotal)
        VALUES ($venta_id, $id, $cantidad, $precio, $subtotal)");

    $conexion->query("UPDATE productos 
        SET stock = stock - $cantidad 
        WHERE id = $id");
}

echo "Venta registrada correctamente";
