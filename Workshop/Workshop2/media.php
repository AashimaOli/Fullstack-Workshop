<?php require_once "function.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | Watch &amp; Listen</title>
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
    <section id="media" class="layout" style="grid-template-columns: 1fr;">
      <div>
        <h2>Watch &amp; Listen</h2>
        <figure class="video">
          <iframe
            src="https://www.youtube.com/embed/AjLQtVu9sto"
            title="Welcome to LearnSimple"
            allowfullscreen>
          </iframe>
          <figcaption>Welcome to LearnSimple</figcaption>
        </figure>
        <audio controls>
          <source src="Photos/Pufino%20-%20Fantasy%20(freetouse.com).mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; <?= currentYear() ?> <?= e($siteName) ?> | 5CS045 Week 1 Workshop</p>
  </footer>
</body>
</html>
