<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pages = [
  'home'    => ['label' => 'Home',     'href' => 'index.php'],
  'menu'    => ['label' => 'Menu',     'href' => 'menu.php'],
  'culture' => ['label' => 'Culture',  'href' => 'culture.php'],
  'story'   => ['label' => 'Our Story','href' => 'story.php'],
  'details' => ['label' => 'Details',  'href' => 'details.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Kusina sa Kalsada') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <?php if (!empty($extraCSS)): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($extraCSS) ?>">
  <?php endif; ?>
</head>
<body>

<nav class="main-nav">
  <a href="index.php" class="nav-logo">KUSINA SA KALSADA</a>
  <div class="nav-links">
    <?php foreach ($pages as $key => $page): ?>
      <a href="<?= $page['href'] ?>"
         class="<?= ($activePage ?? '') === $key ? 'active' : '' ?>">
        <?= $page['label'] ?>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="nav-actions">
    <a href="menu.php" class="btn-nav-ghost"><i class="fa fa-utensils"></i> View Menu</a>
    <a href="login.php" class="btn-nav"><i class="fa fa-lock"></i> Admin</a>
  </div>
</nav>
