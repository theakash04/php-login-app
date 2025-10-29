<?php
declare(strict_types=1);
require __DIR__ . '/themes.php';

$theme = select_theme();
$data  = $theme['data'];

header('Content-Type: text/css');
?>
:root {
<?php foreach (($data['vars'] ?? []) as $k => $v): ?>
  <?= $k ?>: <?= $v ?>;
<?php endforeach; ?>
}
