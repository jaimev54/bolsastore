/* =========================
   Helpers de carrito (LS)
   ========================= */
function getCarrito() {
  return JSON.parse(localStorage.getItem("carrito")) || [];
}
function setCarrito(c) {
  localStorage.setItem("carrito", JSON.stringify(c));
}

/* =========================
   Badge del carrito (navbar)
   ========================= */
function actualizarBadgeCarrito() {
  const badge = document.getElementById("badge-carrito");
  if (!badge) return;
  const carrito = getCarrito();
  const totalItems = carrito.reduce((acc, it) => acc + (it.cantidad || 0), 0);
  badge.textContent = totalItems;
}

/* =========================
   Productos → Agregar
   ========================= */
function agregarAlCarrito(id, event) {
  let carrito = getCarrito();
  const existente = carrito.find(p => p.id === id);

  if (existente) existente.cantidad++;
  else carrito.push({ id, cantidad: 1 });

  setCarrito(carrito);
  actualizarBadgeCarrito();

  // feedback botón
  if (event && event.target) {
    const btn = event.target;
    btn.innerHTML = "<i class='fas fa-check'></i> Añadido";
    btn.disabled = true;
    setTimeout(() => {
      btn.innerHTML = "<i class='fas fa-cart-plus'></i> Agregar al carrito";
      btn.disabled = false;
    }, 1200);
  }
}

/* =========================
   Carrito → Render
   ========================= */
function cargarCarrito() {
  const contenedor = document.getElementById("carrito-listado");
  const totalEl = document.getElementById("total");
  if (!contenedor || !totalEl) return;

  const carrito = getCarrito();

  fetch("data/productos.json")
    .then(r => r.json())
    .then(productos => {
      contenedor.innerHTML = "";
      let total = 0;

      if (!carrito.length) {
        contenedor.innerHTML = `
          <div class="producto" style="grid-column:1/-1;">
            <h3 class="producto__title">Tu carrito está vacío</h3>
            <p class="producto__price" style="color:#666;">Agrega productos desde la tienda.</p>
          </div>`;
        totalEl.textContent = `Total: $0.00`;
        return;
      }

      carrito.forEach(item => {
        const p = productos.find(x => x.id === item.id);
        if (!p) return;

        const subtotal = p.precio * item.cantidad;
        total += subtotal;

        contenedor.innerHTML += `
          <div class="producto" data-id="${p.id}">
            <img class="producto__img" src="${p.imagen}" alt="${p.nombre}">
            <h3 class="producto__title">${p.nombre}</h3>
            <p class="producto__price">$ ${p.precio.toFixed(2)}</p>

            <div class="qty-row">
              <button class="btn btn--icon" onclick="cambiarCantidad(${p.id}, -1)" aria-label="Restar">
                <i class="fas fa-minus"></i>
              </button>
              <span class="qty">${item.cantidad}</span>
              <button class="btn btn--icon" onclick="cambiarCantidad(${p.id}, 1)" aria-label="Sumar">
                <i class="fas fa-plus"></i>
              </button>
            </div>

            <p class="subtotal">Subtotal: <strong>$ ${subtotal.toFixed(2)}</strong></p>

            <button class="btn btn--muted" onclick="eliminarDelCarrito(${p.id})">
              <i class="fas fa-times"></i> Quitar
            </button>
          </div>
        `;
      });

      totalEl.textContent = `Total: $ ${total.toFixed(2)}`;
    });
}

/* =========================
   Carrito → Acciones
   ========================= */
function cambiarCantidad(id, delta) {
  let carrito = getCarrito();
  const item = carrito.find(i => i.id === id);
  if (!item) return;

  item.cantidad += delta;
  if (item.cantidad <= 0) carrito = carrito.filter(i => i.id !== id);

  setCarrito(carrito);
  actualizarBadgeCarrito();
  if (typeof cargarCarrito === "function") cargarCarrito();
}

function eliminarDelCarrito(id) {
  const carrito = getCarrito().filter(i => i.id !== id);
  setCarrito(carrito);
  actualizarBadgeCarrito();
  if (typeof cargarCarrito === "function") cargarCarrito();
}

function vaciarCarrito() {
  localStorage.removeItem("carrito");
  actualizarBadgeCarrito();
  if (typeof cargarCarrito === "function") cargarCarrito();
}

/* =========================
   Init por página
   ========================= */
document.addEventListener("DOMContentLoaded", () => {
  actualizarBadgeCarrito();

  // Si estamos en carrito.php, renderizar carrito
  if (location.pathname.includes("carrito.php")) {
    cargarCarrito();
  }
});
