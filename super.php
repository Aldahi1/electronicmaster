<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'superadmin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Administrador</title>
<link rel="stylesheet" href="styles/styles.css">
</head>

<body class="super-body">
<header class="super-header">Super Administrador</header>
<div class="super-container">
    <div class="super-cards">

        <div class="super-card">
            <h2>Reportes de Empleados</h2>
            <p>Visualiza rendimiento y estadísticas.</p>
            <a href="#reportes" class="super-btn">Ver reportes</a>
        </div>

        <div class="super-card">
            <h2>Añadir Empleado</h2>
            <p>Registra nuevos empleados.</p>
            <a href="#empleados" class="super-btn">Añadir empleado</a>
        </div>

        <div class="super-card">
            <h2>Subir Productos</h2>
            <p>Agrega productos al inventario.</p>
            <a href="#productos" class="super-btn">Subir producto</a>
        </div>

    </div>

    <section id="reportes" class="super-section">
        <h3>Reportes de Empleados</h3>
        <table class="super-table">
            <tr>
                <th>Empleado</th>
                <th>Puesto</th>
                <th>Asistencia</th>
                <th>Ventas</th>
            </tr>
            <tr>
                <td>María López</td>
                <td>Vendedora</td>
                <td>98%</td>
                <td>$23,000</td>
            </tr>
            <tr>
                <td>Carlos Pérez</td>
                <td>Inventario</td>
                <td>92%</td>
                <td>$5,200</td>
            </tr>
        </table>
    </section>

    <section id="empleados" class="super-section">
        <h3>Empleados registrados</h3>
        <table class="super-table">
            <tr>
                <th>Nombre</th>
                <th>Puesto</th>
                <th>Email</th>
            </tr>
            <tr>
                <td>María López</td>
                <td>Vendedora</td>
                <td>maria@example.com</td>
            </tr>
            <tr>
                <td>Carlos Pérez</td>
                <td>Inventario</td>
                <td>carlos@example.com</td>
            </tr>
        </table>
    </section>

    <section id="productos" class="super-section">
        <h3>Catálogo de Productos</h3>

        <div class="super-product-grid">
            <div class="super-product">
                <h4>Camisa deportiva</h4>
                <small>SKU: CAM-001 — $350</small>
            </div>

            <div class="super-product">
                <h4>Zapatillas Running</h4>
                <small>SKU: ZAP-034 — $1,200</small>
            </div>

            <div class="super-product">
                <h4>Mochila escolar</h4>
                <small>SKU: MOC-012 — $490</small>
            </div>
        </div>
    </section>

</div>

</body>
</html>
