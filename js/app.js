// Navegación entre vistas
const menuProductos = document.getElementById('menu-productos');
const menuVentas = document.getElementById('menu-ventas');
const vistaProductos = document.getElementById('vista-productos');
const vistaVentas = document.getElementById('vista-ventas');
const btnRegresar = document.getElementById('btn-regresar');
//Función vista
function activarVista(vista) {
  //Busca los elementos con clase vista - le quita la clase activa.
  document.querySelectorAll('.vista').forEach(v => v.classList.remove('activa'));
  vista.classList.add('activa');
  document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('activo'));
  //Activa botón de menú
  if (vista === vistaProductos) menuProductos.classList.add('activo');
  if (vista === vistaVentas) menuVentas.classList.add('activo');
}


//Muestra la sección de productos y oculta las demás.
//Evita que recargue.
menuProductos.addEventListener('click', (e) => { e.preventDefault(); activarVista(vistaProductos); });
//Botón de ventas-se activa cuando den clic.
menuVentas.addEventListener('click', (e) => { e.preventDefault(); activarVista(vistaVentas); });
//Boton regresar de vista ventas-activa la vista nuevamente.
btnRegresar.addEventListener('click', () => activarVista(vistaProductos));

// Buscador-filtra visualmente las tarjetas de productos en tiempo real.
const buscador = document.getElementById('buscador');
//Evento input - se dispara cada vez que el usuario escribe.
buscador.addEventListener('input', (e) => {
  //Extrae el texto e. - minus - elimina espa
  const q = e.target.value.toLowerCase().trim();
  //Selecciona las tarjetas de producto con clase-
  document.querySelectorAll('.card-producto').forEach(card => {
    //Busca el nombre y se convierte a minúsculas
    const name = card.querySelector('.nombre-producto').textContent.toLowerCase();
    //Muestra el producto
    card.style.display = name.includes(q) ? '' : 'none';
  });
});

//Captura el contenedor principal de modal.
const modal = document.getElementById('productoModal');
//Captura los elementos del modal donde se muestrara los elementos.
const modalImage = document.getElementById('modalImage');
const modalNombre = document.getElementById('modalNombre');
const modalDesc = document.getElementById('modalDesc');
const modalDispon = document.getElementById('modalDisponibilidad');
//Botones para cerrar el modal.
const modalCerrar = document.getElementById('modalCerrar');
const btnCerrarModal = document.getElementById('btnCerrarModal');
//Botón que permite agregar el producto a la venta.
const btnAgregarVenta = document.getElementById('btnAgregarVenta');
//Captura las tarjetas que se muestra en la interfaz.
const cards = document.querySelectorAll('.card-producto');
//Campo del formulario de ventas donde se autocompleta el nomnbre del producto.
const ventaProductoInput = document.getElementById('venta-producto');


//
//Función cuando el usuario hace clic en una tarjeta de producto.
function abrirModalDesdeCard(card) {
  //Se extrae los datos del producto desde los atributos data 
  const name = card.dataset.name || card.querySelector('.nombre-producto').textContent;
  const desc = card.dataset.desc || '';
  const available = card.dataset.availability || 'Disponible';
  const img = card.dataset.img || card.querySelector('.img-producto').src;
  //Inserta los datos en el modal para mostrar infomacion del producto.
  modalImage.src = img;
  modalImage.alt = name;
  modalNombre.textContent = name;
  modalDesc.textContent = desc;
  modalDispon.textContent = available;
  //Muestra el modal y bloquea el scroll del fondo 
  modal.classList.remove('oculto');
  modal.setAttribute('aria-hidden', 'false');
  document.documentElement.style.overflow = 'hidden';
  document.body.style.overflow = 'hidden';
}
//Evento para abrir el modal al hacer clic en la tarjeta.
cards.forEach(card => {
    //Asocia el modal.
  card.addEventListener('click', () => abrirModalDesdeCard(card));
});
//Función para cerrar el modal. 
function cerrarModal() {
  modal.classList.add('oculto');
  modal.setAttribute('aria-hidden', 'true');
  document.documentElement.style.overflow = '';
  document.body.style.overflow = '';
}
//Evento para cerrar el modal. 
modalCerrar.addEventListener('click', cerrarModal);
//Asocia la funcion cerrarModal a los dos botones.
btnCerrarModal.addEventListener('click', cerrarModal);


//
// Agregar a venta
btnAgregarVenta.addEventListener('click', async () => {
  //Guarda el contenido original del botón. 
  const original = btnAgregarVenta.innerHTML;
  btnAgregarVenta.classList.remove('success');
  btnAgregarVenta.innerHTML = original;
  //Toma el nombre del producto que se muestra en el modal
  //Se pega al campo de texto del formulario de ventas.
  const nombre = modalNombre.textContent || '';
  ventaProductoInput.value = nombre;
  //Cierra el modal de producto.
  cerrarModal();
  //Cambia la vista activa a la sección de ventas.
  activarVista(vistaVentas);
  //Se coloca directamente el cursor para que el usuario pueda escribir.
  const cantidadInput = document.getElementById('venta-cantidad');
  if (cantidadInput) cantidadInput.focus();
});

//
//Ventas
//Captura el formulario de ventas por el ID
const formVentas = document.getElementById('formVentas');
//Crea contenedor para los mensajes flotantes y se agrega al cuerpo.
const toast = document.createElement('div');
toast.className = 'toast';
document.body.appendChild(toast);
//Muestra un mensaje flitante 
function mostrarToast(msg) {
  //ideal para errores  o confirmaciones. 
  toast.textContent = msg;
  toast.classList.add('mostrar');
  setTimeout(() => toast.classList.remove('mostrar'), 2500);
}
//Crea una burbuja de confirmación con dos botones. 
function mostrarBurbuja() {
  const burbuja = document.createElement('div');
  burbuja.className = 'burbuja-confirm';
  burbuja.innerHTML = '¿Registrar otra venta? <button id="siOtra" class="btn-accion">Sí</button> <button id="noOtra" class="btn-accion secondary">No</button>';
  document.body.appendChild(burbuja);
  //Si el usuario elige si, se queda en la vista de ventas.
  document.getElementById('siOtra').onclick = () => burbuja.remove();
  //Se elige no, regresa a la vista de productos.
  document.getElementById('noOtra').onclick = () => {
    burbuja.remove();
    activarVista(vistaProductos);
  };
}
//Capturación del formulario y evitar que se recargue. 
formVentas.addEventListener('submit', (e) => {
  e.preventDefault();
  //Validación de campos.
  const producto = document.getElementById('venta-producto').value.trim();
  const cantidad = Number(document.getElementById('venta-cantidad').value);
  const metodo = document.getElementById('venta-metodo').value;

  if (!producto || !cantidad || !metodo) {
    mostrarToast('Completa todos los campos');
    return;
  }
  //Se guarda en local.
  const ventas = JSON.parse(localStorage.getItem('ventas') || '[]');
  ventas.push({ producto, cantidad, metodo, fecha: new Date().toISOString() });
  localStorage.setItem('ventas', JSON.stringify(ventas));
  //Confirmación y reinicio 
  mostrarToast('Venta registrada correctamente');
  formVentas.reset();
  setTimeout(mostrarBurbuja, 400);
});