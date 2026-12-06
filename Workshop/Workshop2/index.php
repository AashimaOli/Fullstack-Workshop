
<?php require_once "function.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | Student Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <a class="logo" href="#top">Learn<b>Simple</b></a>
    <nav>
      <?php foreach ($nav as $page => $label): ?>
        <a href="<?= e($page) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </header>

  <main>

    <section class="hero" id="top">
      <div class="hero-text">
        <h1>Learn skills that<br>move your career forward</h1>
        <p>Simple lessons, clear goals and free resources made for students.</p>
        <a class="btn" href="courses.php">Explore Courses</a>
      </div>
      <figure>
        <img src="https://i.pinimg.com/236x/e4/73/ba/e473ba0bc2b63c5930844b086dff29aa.jpg?w=900"
             alt="Student learning web development">
        <figcaption>Start with HTML &amp; CSS</figcaption>
      </figure>
    </section>

           <section id="why" class="features">
      <?php foreach ($features as [$title, $text, $type, $src, $alt]): ?>
        <article>
          <?php if ($type === "video"): ?>
            <iframe src="<?= e($src) ?>" title="<?= e($alt) ?>" allowfullscreen></iframe>
          <?php elseif ($type === "localvideo"): ?>
            <video controls src="<?= e($src) ?>"></video>
          <?php else: ?>
            <img src="<?= e($src) ?>" alt="<?= e($alt) ?>">
          <?php endif; ?>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
        </article>
      <?php endforeach; ?>
    </section>

    <div class="layout" style="grid-template-columns: 1fr;">

      <div>
        <section id="courses">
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
        </section>

        <section id="media">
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
        </section>

        <section id="resources">
          <h2>Free Resources</h2>
          <ul class="links">
            <?php foreach ($resources as $name => $url): ?>
              <li><a href="<?= e($url) ?>"><?= e($name) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </section>
      </div>

     

    </div>
  </main>

  <footer>
    <p>&copy; <?= currentYear() ?> <?= e($siteName) ?> | 5CS045 Week 1 Workshop</p>
  </footer>

</body>
</html>