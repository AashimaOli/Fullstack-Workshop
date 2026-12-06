header.php
<?php
  $siteName = "LearnSimple";

  $nav = [
    "index.php#courses" => "Courses",
    "media.php"         => "Watch & Listen",
    "resources.php"     => "Resources",
  ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | <?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <a class="logo" href="index.php">Learn<b>Simple</b></a>
    <nav>
      <?php foreach ($nav as $link => $label): ?>
        <a href="<?= e($link) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </header>