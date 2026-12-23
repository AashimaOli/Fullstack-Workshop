<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Watch and listen';
include __DIR__ . '/header.php';
?>
<main class="page-content">
  <section class="page-intro">
    <p class="eyebrow">Take a learning break</p>
    <h1>Watch and listen</h1>
    <p>Use the video and audio below while you explore the rest of the learning library.</p>
  </section>

  <section class="media-grid">
    <article class="media-panel">
      <h2>Short lesson</h2>
      <video controls preload="metadata" src="Photos/video.mp4">
        Your browser does not support the video element.
      </video>
    </article>
    <article class="media-panel">
      <h2>Study soundtrack</h2>
      <p>Put on some background music while you work through a lesson.</p>
      <audio controls preload="metadata">
        <source src="Photos/Pufino%20-%20Fantasy%20%28freetouse.com%29.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
      </audio>
    </article>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
