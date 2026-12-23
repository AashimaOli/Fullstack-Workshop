<?php
  $siteName = "LearnSimple";
  $currentPage = basename($_SERVER["SCRIPT_NAME"] ?? "index.php");
  $basePath = basename(dirname($_SERVER["SCRIPT_NAME"] ?? '')) === 'crud' ? '../' : '';
  $nav = [
    $basePath . "index.php"     => "Home",
    $basePath . "courses.php"   => "Courses",
    $basePath . "resources.php" => "Resources",
    $basePath . "media.php"     => "Watch & Listen",
  ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | <?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= e($basePath . 'style.css') ?>">
</head>
<body>

  <header>
    <a class="logo" href="<?= e($basePath . 'index.php') ?>">Learn<b>Simple</b></a>
    <nav>
      <?php foreach ($nav as $link => $label): ?>
        <a href="<?= e($link) ?>"<?= $currentPage === $link ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </header>