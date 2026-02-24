<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'gerente') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!--Titulo-->
  <title>Reporte de Ventas</title>
  <!--Enlazar nuestra hoja de estilos-->
  <link rel="stylesheet" href="styles/styles.css">
</head>

<body class="productos"> <!--Información que se ve-cuerpo-->
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="perfil">
      <img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" alt="Avatar" class="avatar">
      <h2 class="nombre-empleado">Carlos</h2>
      <p class="rol-empleado">Gerente</p>
    </div>
    <!-- Contenedor para el navbar -->
    <div id="nevbar"></div>
  </aside>

    <!--Contenido principal -->
    <main class="contenido">
      <header class="header-interfaz">
        <img class="lo" src="img/master.jpeg" alt="Logo Empresa" width="90">
        <h1 class="slogan-header">
          "Un gran líder no solo dirige, inspira. Cada meta alcanzada comienza con tu ejemplo"
        </h1>
      </header>

      <!--Tabla de Reportes de Ventas -->
      <section class="reporte-ventas">
        <h2 class="titulo-tabla">Reportes de Ventas</h2>
        <div class="tabla-container">
          <table class="tabla-ventas">
            <thead>
              <tr>
                <th>Empleado</th>
                <th>Nombre</th>
                <th>Monto</th>
                <th>Fecha</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" alt="Alex" class="img-empleado"></td>
                <td>Alex</td>
                <td>$123.30</td>
                <td>02/09/25</td>
              </tr>
              <tr>
                <td><img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" alt="Marco" class="img-empleado"></td>
                <td>Marco</td>
                <td>$380.44</td>
                <td>02/09/25</td>
              </tr>
              <tr>
                <td><img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" alt="Mariah" class="img-empleado"></td>
                <td>Mariah</td>
                <td>$241.00</td>
                <td>02/09/25</td>
              </tr>
              <tr>
                <td><img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" alt="Valerie" class="img-empleado"></td>
                <td>Valerie</td>
                <td>$356.89</td>
                <td>01/09/25</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <script>
    // Función para cargar un archivo HTML en un contenedor
    function loadHTML(id, file) {
      fetch(file)
        .then(response => response.text())
        .then(data => {
          document.getElementById(id).innerHTML = data;
        })
        .catch(error => console.error('Error al cargar ' + file, error));
    }
    // Cargar componentes
    loadHTML("nevbar", "components/nevbar.html");
  </script>

</body>
</html>
