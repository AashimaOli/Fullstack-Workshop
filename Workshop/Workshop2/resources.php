<?php require_once "function.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | Resources</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a class="logo" href="index.php">Learn<b>Simple</b></a>
    <nav>
      <?php foreach ($nav as $page => $label): ?>
        <a href="<?= e($page) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </header>

  <main>
    <section id="resources" class="layout" style="grid-template-columns: 1fr;">
      <div>
        <h2>Free Resources</h2>
        <ul class="links">
          <?php foreach ($resources as $name => $url): ?>
            <li><a href="<?= e($url) ?>"><?= e($name) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; <?= currentYear() ?> <?= e($siteName) ?> | 5CS045 Week 1 Workshop</p>
  </footer>
</body>
</html>
