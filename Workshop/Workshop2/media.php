<?php
  require_once "functions.php";
  $pageTitle = "Watch & Listen";
  include "header.php";
?>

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

<?php include "footer.php"; ?>