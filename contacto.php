<?php
include("includes/header.php");

// ---------- Procesado del formulario ----------
$exito = null;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Honeypot anti-spam (campo oculto que debe venir vacío)
  if (!empty($_POST['website'])) {
    $errores[] = "Detección anti-spam activada.";
  }

  // Sanitizar/validar
  $nombre  = trim($_POST['nombre'] ?? '');
  $email   = trim($_POST['email'] ?? '');
  $asunto  = trim($_POST['asunto'] ?? 'Consulta desde BolsaStore');
  $mensaje = trim($_POST['mensaje'] ?? '');

  if ($nombre === '')  $errores[] = "El nombre es obligatorio.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";
  if ($mensaje === '') $errores[] = "El mensaje es obligatorio.";

  if (!$errores) {
    // Guardar en JSON (append)
    $rutaJson = __DIR__ . '/data/contactos.json';
    if (!file_exists($rutaJson)) {
      // crear archivo inicial
      file_put_contents($rutaJson, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    $lista = json_decode(file_get_contents($rutaJson), true);
    if (!is_array($lista)) $lista = [];

    $lista[] = [
      'fecha'   => date('Y-m-d H:i:s'),
      'nombre'  => $nombre,
      'email'   => $email,
      'asunto'  => $asunto,
      'mensaje' => $mensaje,
      'ip'      => $_SERVER['REMOTE_ADDR'] ?? ''
    ];

    file_put_contents($rutaJson, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $exito = "¡Gracias, $nombre! Hemos recibido tu mensaje y te responderemos al correo $email.";
    // Limpiar campos tras guardar
    $nombre = $email = $asunto = $mensaje = '';
  }
}
?>

<section class="section contacto">
  <h1>Contacto</h1>

  <?php if ($exito): ?>
    <div class="alert alert--success"><?= htmlspecialchars($exito) ?></div>
  <?php endif; ?>

  <?php if ($errores): ?>
    <div class="alert alert--error">
      <ul>
        <?php foreach ($errores as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="contacto__form" method="post" action="contacto.php" novalidate>
    <!-- honeypot -->
    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

    <div class="field">
      <label for="nombre">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre ?? '') ?>">
    </div>

    <div class="field">
      <label for="email">Correo electrónico</label>
      <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>">
    </div>

    <div class="field">
      <label for="asunto">Asunto (opcional)</label>
      <input type="text" id="asunto" name="asunto" placeholder="Consulta desde BolsaStore" value="<?= htmlspecialchars($asunto ?? '') ?>">
    </div>

    <div class="field field--full">
      <label for="mensaje">Mensaje</label>
      <textarea id="mensaje" name="mensaje" rows="5" required><?= htmlspecialchars($mensaje ?? '') ?></textarea>
    </div>

    <div class="actions">
      <button class="btn" type="submit">
        <i class="fas fa-paper-plane"></i> Enviar
      </button>
    </div>
  </form>
</section>

<?php include("includes/footer.php"); ?>
