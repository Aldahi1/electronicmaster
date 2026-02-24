<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'empleado') {
    header("Location: login.php");
    exit();
}
?> 

<!DOCTYPE html>
<html lang="es">
<head><!--Información del navegador-->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!--Titulo-->
  <title>Empleado</title>
  <link rel=”preload” href=”styles/styles.css” as=”style”>
  <!--Enlazar nuestra hoja de estilos-->
  <link rel="stylesheet" href="styles/styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"> 
</head>
<body class="productos"> <!--Información que se ve-cuerpo-->
  <!--Sidebar-->
  <aside class="sidebar">
    <div class="perfil">
      <img src="https://cdn-icons-png.flaticon.com/512/219/219983.png" alt="Perfil" class="avatar">
      <h3 class="nombre-empleado">Alex</h3>
      <p class="rol-empleado">Vendedor</p>
    </div>
    <!-- Contenedor para el navbar -->
    <div id="navbar"></div>
  </aside>

  <!--Contenido-->
  <main class="contenido">
    <!--Header-->
    <header class="header-interfaz">
      <h2 class="slogan-header">"El mejor catálogo para tus clientes"</h2>
    </header>

    <!--Vista-Dashboard (Productos)-->
    <section id="vista-productos" class="vista activa">
      <section class="buscador-section">
        <input type="text" class="input-buscador" id="buscador" placeholder="Buscar producto..." />
      </section>

      <section class="productos-grid" id="productosGrid">
        <!-- 12 productos con data-attributes para modal -->
        <!--data desc-vistas rapidas-->
        <article class="card-producto" data-name="Iphone 17 Pro" data-desc="El Iphone 17 Pro es el modelo
          premium de Apple para 2025, diseñado para quienes buscan rendimiento y creatividad sin compromisos." data-availability="Disponible" data-img="img/17pro.webp">
          <img class="img-producto" src="img/17pro.webp" alt="Iphone 17 Pro">
          <h4 class="nombre-producto">Iphone 17 Pro</h4>
          <p class="precio-producto">$29,999</p>
        </article>
        <article class="card-producto" data-name="Iphone 17Air" data-desc="El Iphone 17 Air se posiciona como una opción ligera y 
          potente intermedia entre el iphone 17 base y los modelos Pro." data-availability="Disponible" data-img="img/17air.webp">
          <img class="img-producto" src="img/17air.webp" alt="Iphone 17Air">
          <h4 class="nombre-producto">Iphone 17Air</h4>
          <p class="precio-producto">$25,999</p>
        </article>
        <article class="card-producto" data-name="Iphone 16 Pro" data-desc="El Iphone 16 Pro representa la cima de la gama alta de Apple en 
          México, combinando diseño elegante, rendimiento extremo y capacidades multimedia avanzados." data-availability="Disponible" data-img="img/16pro.jpg">
          <img class="img-producto" src="img/16pro.jpg" alt="Iphone 16 Pro">
          <h4 class="nombre-producto">Iphone 16 Pro</h4>
          <p class="precio-producto">$16,699</p>
        </article>
        <article class="card-producto" data-name="Iphone 15 Pro" data-desc="El Iphone 15 Pro combina diseño premium, rendimiento gráfico de 
          alto nivel, sistema fotográfico profesional y funciones innovadoras como el Botón de Acción." data-availability="Disponible" data-img="img/15pro.webp">
          <img class="img-producto" src="img/15pro.webp" alt="Iphone 15 Pro">
          <h4 class="nombre-producto">Iphone 15 Pro</h4>
          <p class="precio-producto">$13,699</p>
        </article>
        <article class="card-producto" data-name="Iphone 14 Pro" data-desc="El Iphone 14 Pro ofrece un alto rendimiento y características
          avanzadas de fotografía y multimedia en México." data-availability="Disponible" data-img="img/iphone.jpg.webp">
          <img class="img-producto" src="img/iphone.jpg.webp" alt="Iphone 14 Pro">
          <h4 class="nombre-producto">Iphone 14 Pro</h4>
          <p class="precio-producto">$12.699</p>
        </article>
        <article class="card-producto" data-name="Samsung S24 ultra" data-desc="El Galaxy S24 Ultra combina potencia, diseño duradero, cámara de última generación
          y herramientas avanzadas de inteligencia artificial." data-availability="Disponible" data-img="img/samsung.jpg.webp">
          <img class="img-producto" src="img/samsung.jpg.webp" alt="Samsung S24 ultra">
          <h4 class="nombre-producto">Samsung S24 Ultra</h4>
          <p class="precio-producto">$26,597</p>
        </article>
        <article class="card-producto" data-name="Samsung S24+" data-desc="El Samsung Galaxy S24 Plus combina potencia, fotografía avanzada,
          autonomía prolongada y funciones de inteligencia para usuarios que buscan un smartphone de alto rendimiento 
          y versatilidad." data-availability="Disponible" data-img="img/s24plus.jpg">
          <img class="img-producto" src="img/s24plus.jpg" alt="Samsung S24+">
          <h4 class="nombre-producto">Samsung S24+</h4>
          <p class="precio-producto">$24,550</p>
        </article>
        <article class="card-producto" data-name="Samsung S24" data-desc="El Samsung Galaxy S24 combina diseño elegante, cámara profesional, 
          pantalla de alta resolución, batería duradera y funciones avanzadas de IA." data-availability="Disponible" data-img="img/s24.jpg">
          <img class="img-producto" src="img/s24.jpg" alt="Samsung S24">
          <h4 class="nombre-producto">Samsung S24</h4>
          <p class="precio-producto">$19,947</p>
        </article>
        <article class="card-producto" data-name="Samsung S24 Fe" data-desc="El Galaxy S24 FE es considerado el mejor ´Fan Edition´
          de la serie hasta ahora, ofreciendo diseño y rendimiento cercanos a los modelos S24+." data-availability="Disponible" data-img="img/s24fe.webp">
          <img class="img-producto" src="img/s24fe.webp" alt="Samsung S24 Fe">
          <h4 class="nombre-producto">Samsung S24 Fe</h4>
          <p class="precio-producto">$15,499</p>
        </article>
        <article class="card-producto" data-name="Samsung S23 Ultra" data-desc="El Galaxy S23 Ultra mantiene el diseño minimalista y ergonómico de la serie,
          con frontales menos curvos y laterales planos, lo que mejora la experiencia táctil y reduce problemas de pulsación fantasma." data-availability="Disponible" data-img="img/s23ultra.jpg">
          <img class="img-producto" src="img/s23ultra.jpg" alt="Samsung S23 Ultra">
          <h4 class="nombre-producto">Samsung S23 Ultra</h4>
          <p class="precio-producto">$18,000</p>
        </article>
        <article class="card-producto" data-name="Xiaomi Redmi Note 14 Pro" data-desc="El Redmi Note 14 Pro combina pantalla de alta gama, fotografía 
          profesional con Al rendimiento eficiente y diseño robusto." data-availability="Disponible" data-img="img/red14pro.jpg">
          <img class="img-producto" src="img/red14pro.jpg" alt="Xiaomi Redmi Note 14 Pro">
          <h4 class="nombre-producto">Xiaomi Redmi Note 14 Pro</h4>
          <p class="precio-producto">$10,999</p>
        </article>
      </section>
    </section>

    <!--Vista ventas-oculta por defecto-->
    <section id="vista-ventas" class="vista oculto">
      <div class="ventas-header">
        <button id="btn-regresar" class="btn-accion">← Regresar</button>
        <h2 class="titulo-ventas">Registrar Venta</h2>
      </div>

      <form class="form-ventas" id="formVentas">
        <label>Nombre del producto
          <input type="text" id="venta-producto" placeholder="Ej. iPhone 14 Pro" required />
        </label>

        <label>Cantidad
          <input type="number" id="venta-cantidad" min="1" value="1" required />
        </label>

        <label>Método de pago
          <select id="venta-metodo" required>
            <option value="">Seleccionar...</option>
            <option>Efectivo</option>
            <option>Tarjeta (Crédito / Débito)</option>
            <option>Transferencia</option>
            <option>Terminal bancaria</option>
            <option>Pago mixto</option>
          </select>
        </label>

        <button type="submit" class="btn-enviar">Registrar</button>
      </form>
    </section>

  </main>

  <!--Modal del producto (cristal)-->
  <aside id="productoModal" class="modal oculto" aria-hidden="true">
    <div class="modal-card">
      <button class="modal-close" id="modalCerrar" aria-label="Cerrar">✕</button>
      <div class="modal-body">
        <img id="modalImage" src="" alt="Imagen producto" class="modal-img">
        <div class="modal-info">
          <h3 id="modalNombre" class="modal-nombre">Producto 1</h3>
          <p id="modalDesc" class="modal-desc">Descripción breveroducto.</p>
          <p id="modalDisponibilidad" class="modal-available">Disponible</p>
          <div class="modal-actions">
            <button id="btnAgregarVenta" class="btn-accion agregar-btn">Agregar a venta</button>
            <button id="btnCerrarModal" class="btn-accion secondary">Regresar</button>
          </div>
        </div>
      </div>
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
    loadHTML("navbar", "components/navbar.html");
  </script>
  
</body>
</html>