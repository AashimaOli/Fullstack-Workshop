<?php require_once "function.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | Courses</title>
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
    <section id="courses" class="layout" style="grid-template-columns: 1fr;">
      <div>
        <h2>Popular Courses</h2>
        <div class="cards">
          <?php foreach ($courses as [$title, $text, $img]): ?>
            <article>
              <img src="<?= e($img) ?>" alt="<?= e($title) ?> course">
              <h3><?= e($title) ?></h3>
              <p><?= e($text) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; <?= currentYear() ?> <?= e($siteName) ?> | 5CS045 Week 1 Workshop</p>
  </footer>
</body>
</html>
