<?php include("includes/header.php"); ?>

<section class="section text-center">
  <h1>Bienvenida a BolsaStore</h1>
  <p>Encuentra las bolsas más elegantes y modernas para cualquier ocasión.</p>
  <p>
    <a href="productos.php" class="btn">
      <i class="fas fa-shopping-bag"></i> Ver productos
    </a>
  </p>
</section>

<section class="section">
  <h2>Nuestros productos destacados</h2>
  <div class="productos">
    <div class="listado">
      <?php
      $archivo = __DIR__ . '/data/productos.json';
      if (file_exists($archivo)) {
          $productos = json_decode(file_get_contents($archivo), true);
          $destacados = array_slice($productos, 0, 3); // 3 primeros
          foreach ($destacados as $producto) {
              echo "<div class='producto'>
                      <img class='producto__img' src='{$producto['imagen']}' alt='{$producto['nombre']}'>
                      <h3 class='producto__title'>{$producto['nombre']}</h3>
                      <p class='producto__price'>$ {$producto['precio']}</p>
                      <a href='productos.php' class='btn'>Ver más</a>
                    </div>";
          }
      }
      ?>
    </div>
  </div>
</section>

<?php include("includes/footer.php"); ?>
