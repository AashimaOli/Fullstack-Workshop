<?php
require_once __DIR__ . '/functions.php';

$pageTitle = 'Learn Simple';
$courses = [];
$resourceCount = 0;
$databaseError = '';
try {
    $pdo = db();
    $courses = $pdo->query(
        'SELECT CourseID, CourseName, Description, Level, DurationWeeks, ImageURL
         FROM Course
         ORDER BY CourseID'
    )->fetchAll();
    $resourceCount = (int) $pdo->query('SELECT COUNT(*) FROM LearningResource')->fetchColumn();
} catch (RuntimeException | PDOException $exception) {
    error_log($exception->getMessage());
    $databaseError = 'The database is currently unavailable. Start the MySQL tunnel at 127.0.0.1:3307 and set the DB_USER and DB_PASSWORD environment variables.';
}
$featuredCourses = array_slice($courses, 0, 3);
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

$features = [
    ['Short lessons', 'Make steady progress with focused, approachable material.', 'video', 'Photos/video.mp4'],
    ['Practice as you learn', 'Turn new ideas into skills with hands-on practice.', 'image', 'Photos/practice.jpeg'],
    ['Free access', 'Explore learning materials without a paywall.', 'image', 'Photos/freeAccess.jpeg'],
];

include __DIR__ . '/header.php';
?>
<main>
  <?php if ($databaseError !== ''): ?>
    <section class="page-content">
      <div class="error-box" role="alert">
        <strong>Database setup required</strong>
        <p><?= e($databaseError) ?></p>
      </div>
    </section>
  <?php endif; ?>
  <section class="hero" id="top">
    <div class="hero-text">
      <p class="eyebrow">Learning, made simple</p>
      <h1>Small lessons.<br>Big possibilities.</h1>
      <p>Build practical skills with clear courses and useful resources you can explore at your own pace.</p>
      <div class="hero-actions">
        <a class="btn" href="courses.php">Explore courses</a>
        <a class="text-link" href="resources.php">Browse resources <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="hero-stats" aria-label="Learning library statistics">
        <div><strong><?= e((string) count($courses)) ?></strong><span>courses</span></div>
        <div><strong><?= e((string) $resourceCount) ?></strong><span>free resources</span></div>
      </div>
    </div>
    <figure class="hero-figure">
      <img src="Photos/practice.jpeg" alt="A student working on a learning exercise">
      <figcaption>Start where you are. Keep growing.</figcaption>
    </figure>
  </section>

  <section class="features" aria-label="Why learn with LearnSimple">
    <?php foreach ($features as [$title, $text, $type, $src]): ?>
      <article>
        <?php if ($type === 'video'): ?>
          <video controls preload="metadata" src="<?= e($src) ?>">
            Your browser does not support the video element.
          </video>
        <?php else: ?>
          <img src="<?= e($src) ?>" alt="">
        <?php endif; ?>
        <h3><?= e($title) ?></h3>
        <p><?= e($text) ?></p>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="content-section" id="courses">
    <div class="section-heading">
      <div>
        <p class="eyebrow">Choose your next step</p>
        <h2>Popular courses</h2>
      </div>
      <a class="text-link" href="courses.php">View all courses <span aria-hidden="true">&rarr;</span></a>
    </div>
    <?php if ($featuredCourses === []): ?>
      <p class="empty-state">Courses will appear here once they are added to the learning library.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($featuredCourses as $course): ?>
          <?php $image = safeWebUrl($course['ImageURL']) ?? 'Photos/freeAccess.jpeg'; ?>
          <article class="course-card">
            <img src="<?= e($image) ?>" alt="<?= e($course['CourseName']) ?> course">
            <div class="card-content">
              <p class="eyebrow"><?= e($course['Level']) ?></p>
              <h3><?= e($course['CourseName']) ?></h3>
              <p><?= e($course['Description']) ?></p>
              <span class="tag"><?= e(formatDuration((int) $course['DurationWeeks'])) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if ($courseSummaries !== []): ?>
    <section class="study-summary">
      <div>
        <p class="eyebrow">A clear path forward</p>
        <h2>Plan your learning at a glance</h2>
        <p><?= e((string) count($courses)) ?> courses with <?= e(formatDuration($totalWeeks)) ?> of guided study time.</p>
      </div>
      <ul class="glance">
        <?php foreach (array_slice($courseSummaries, 0, 4) as $summary): ?>
          <li><?= e($summary) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <section class="cta-panel">
    <div>
      <p class="eyebrow">Your next idea starts here</p>
      <h2>Find a resource that gets you moving.</h2>
    </div>
    <a class="btn btn-light" href="resources.php">Explore the library</a>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
