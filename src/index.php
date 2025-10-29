<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';
require __DIR__ . '/themes.php'; 
$theme = select_theme();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll = trim($_POST['roll_no'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($roll === '' || $pass === '') {
        $error = "Please enter both Roll No and Password.";
    } else {
        // Hash the incoming password with SHA-256 (demo).
        // For production: use password_hash()/password_verify() with bcrypt/argon2.
        $passHash = hash('sha256', $pass);

        $stmt = db()->prepare("SELECT id, name, roll_no, section, semester, college 
                               FROM users 
                               WHERE roll_no = :roll AND password_hash = :ph LIMIT 1");
        $stmt->execute([':roll' => $roll, ':ph' => $passHash]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: /welcome.php");
            exit;
        } else {
            $error = "Invalid roll number or password.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Portal — Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/base.css">
  <link rel="stylesheet" href="/theme.css.php?theme=<?= htmlspecialchars($theme['key']) ?>">
</head>
<body data-theme="<?= htmlspecialchars($theme['key']) ?>">
  <div class="page">
    <div class="card">
      <h1>Welcome 👋</h1>
      <p class="muted">Sign in to your student portal</p>

      <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" class="form">
        <div>
          <label for="roll_no">Roll No</label>
          <input id="roll_no" name="roll_no" type="text" placeholder="e.g. BCA-40412-23" required>
        </div>

        <div>
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="••••••••" required>
        </div>

        <button type="submit">Log in</button>
      </form>
    </div>
  </div>
</body>
</html>
