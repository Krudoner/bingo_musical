<?php
declare(strict_types=1);

require __DIR__ . '/../../lib/bootstrap.php';

$canciones = array_slice(canciones_prueba(), 0, 9);

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cartón 3x3 · Vista PHP</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f4f5f9; margin: 0; padding: 1.5rem; }
    .grid { display: grid; grid-template-columns: repeat(3, minmax(140px, 1fr)); gap: .75rem; max-width: 680px; }
    .casilla { background: #fff; border: 1px solid #d0d5dd; border-radius: 10px; padding: .9rem; display: flex; flex-direction: column; gap: .25rem; }
    .estilo { font-size: .8rem; color: #475467; text-transform: uppercase; }
  </style>
</head>
<body>
  <h1>Cartón inicial (PHP)</h1>
  <div class="grid">
    <?php foreach ($canciones as $idx => $c): ?>
      <article class="casilla">
        <span class="estilo">#<?= (int) $idx ?> · <?= h((string) $c['style_slug']) ?></span>
        <strong><?= h((string) $c['title']) ?></strong>
        <small><?= h((string) $c['artist']) ?></small>
      </article>
    <?php endforeach; ?>
  </div>
</body>
</html>