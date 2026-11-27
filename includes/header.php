<?php $pageTitle = $pageTitle ?? 'VillageConnect'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | VillageConnect</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">V</span><span>Village<span class="brand-light">Connect</span></span></a>
  <nav>
    <?php if (!empty($_SESSION['admin_id'])): ?>
      <a href="index.php">Dashboard</a><a href="households.php">Households</a><a href="surveys.php">Surveys</a><a href="logout.php">Logout</a>
    <?php else: ?><a href="login.php">Admin Login</a><?php endif; ?>
  </nav>
</header>
<main class="container">
