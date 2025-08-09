<?php
include("includes/header.php");

// Cargar productos desde JSON con ruta segura
$archivo = __DIR__ . '/data/productos.json';
if (!file_exists($archivo)) {
  die("No se encontró el archivo de productos: $archivo");
}
$contenido  = file_get_contents($archivo);
$productos  = json_decode($contenido, true);
if (json_last_error() !== JSON_ERROR_NONE) {
  die("Error en el JSON: " . json_last_error_msg());
}
?>

<h2 class="text-center">Productos</h2>

<div class="productos">
  <div class="listado">
    <?php foreach ($productos as $producto): ?>
      <div class="producto">
        <img class="producto__img" src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
        <h3 class="producto__title"><?= htmlspecialchars($producto['nombre']) ?></h3>
        <p class="producto__price">$ <?= number_format($producto['precio'], 2) ?></p>
        <button class="btn" onclick="agregarAlCarrito(<?= (int)$producto['id'] ?>, event)">
          <i class="fas fa-cart-plus"></i> Agregar al carrito
        </button>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include("includes/footer.php"); ?>
