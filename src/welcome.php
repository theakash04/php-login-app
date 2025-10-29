<?php
declare(strict_types=1);
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /index.php");
    exit;
}

$user = $_SESSION['user'];
require __DIR__ . '/themes.php';
$theme = select_theme();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Welcome — <?= htmlspecialchars($user['name']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/base.css">
  <link rel="stylesheet" href="/theme.css.php?theme=<?= htmlspecialchars($theme['key']) ?>">
</head>
<body data-theme="<?= htmlspecialchars($theme['key']) ?>">
  <div class="page welcome">
    <div class="card">
      <h1>Welcome, <?= htmlspecialchars($user['name']) ?> 🎉</h1>
      <p class="muted">You have successfully logged in.</p>

      <div class="grid">
        <div class="kv"><span>Roll No</span><strong><?= htmlspecialchars($user['roll_no']) ?></strong></div>
        <div class="kv"><span>Section</span><strong><?= htmlspecialchars($user['section']) ?></strong></div>
        <div class="kv"><span>Semester</span><strong><?= (int)$user['semester'] ?></strong></div>
        <div class="kv"><span>College</span><strong><?= htmlspecialchars($user['college']) ?></strong></div>
      </div>

      <div class="actions">
        <a class="button secondary" href="/logout.php">Log out</a>
      </div>
    </div>
  </div>
</body>
</html>
