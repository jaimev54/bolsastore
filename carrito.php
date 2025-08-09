<?php
include("includes/header.php");
?>

<h2>Carrito</h2>

<div class="productos">
  <div class="listado" id="carrito-listado">
    <!-- Aquí se inyectan las tarjetas del carrito con JS -->
  </div>
</div>

<div class="text-center" style="margin: 20px 0 32px;">
  <p id="total" style="font-size:1.2rem; font-weight:700; margin-bottom:14px;">Total: $0.00</p>

  <button class="btn" id="btn-checkout" style="margin-right:10px;">
    <i class="fas fa-credit-card"></i> Proceder al pago
  </button>

  <button class="btn" style="background:#b02a37;" onclick="vaciarCarrito()">
    <i class="fas fa-trash"></i> Vaciar carrito
  </button>
</div>

<?php
include("includes/footer.php");
