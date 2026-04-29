
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Rezept App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #181a1b; color: #f1f1f1; min-height: 100vh; }
        .card { background-color: #23272b; border: none; }
        .form-control, .form-select { background-color: #23272b; color: #f1f1f1; border: 1px solid #343a40; }
        .form-control:focus, .form-select:focus { background-color: #23272b; color: #fff; border-color: #495057; }
        .btn-primary { background-color: #0d6efd; border: none; }
        .btn-primary:hover { background-color: #0b5ed7; }
        a, a:visited { color: #66bfff; }
        .result { margin-top: 20px; font-size: 1.2rem; }
        .logo { font-size: 2.5rem; margin-bottom: 10px; }
        .navbar { background-color: #23272b !important; }
        .navbar-brand, .nav-link { color: #f1f1f1 !important; }
        .nav-link.active { color: #0d6efd !important; }
    </style>
<link rel="manifest" href="https://worldappli.com/rezept_app/manifest.json">
<meta name="theme-color" content="#0d6efd">
<link rel="apple-touch-icon" href="https://worldappli.com/rezept_app/assets/images/icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('https://worldappli.com/rezept_app/service-worker.js');
    });
  }
</script>
</head>
<body>
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">🥖 Rezept App</a>
    <div>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link<?php if(basename($_SERVER['PHP_SELF'])=='index.php') echo ' active'; ?>" href="index.php">Rechner</a></li>
        <li class="nav-item"><a class="nav-link<?php if(basename($_SERVER['PHP_SELF'])=='rezepte.php') echo ' active'; ?>" href="rezepte.php">Rezepte</a></li>
        <li class="nav-item"><a class="nav-link<?php if(basename($_SERVER['PHP_SELF'])=='rezept_erstellen.php') echo ' active'; ?>" href="rezept_erstellen.php">Rezept erstellen</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">