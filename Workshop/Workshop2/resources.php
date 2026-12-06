<?php
  require_once "functions.php";
  $pageTitle = "Free Resources";

  $resources = [
    "Coursera"  => "https://coursera.org",
    "W3Schools" => "https://www.w3schools.com",
  ];

  include "header.php";
?>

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

<?php include "footer.php"; ?>