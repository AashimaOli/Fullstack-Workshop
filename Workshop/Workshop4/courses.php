<?php
require_once __DIR__ . '/functions.php';

$pageTitle = 'Courses';
$courses = [];
$databaseError = '';
try {
    $courses = db()->query(
        'SELECT CourseID, CourseName, Description, Level, DurationWeeks, ImageURL
         FROM Course
         ORDER BY CourseName'
    )->fetchAll();
} catch (RuntimeException | PDOException $exception) {
    error_log($exception->getMessage());
    $databaseError = 'The database is currently unavailable. Start the MySQL tunnel at 127.0.0.1:3307 and set the DB_USER and DB_PASSWORD environment variables.';
}

include __DIR__ . '/header.php';
?>
<main class="page-content">
  <?php if ($databaseError !== ''): ?>
    <div class="error-box" role="alert">
      <strong>Database setup required</strong>
      <p><?= e($databaseError) ?></p>
    </div>
  <?php endif; ?>
  <section class="page-intro">
    <p class="eyebrow">Build your next skill</p>
    <h1>Explore courses</h1>
    <p>Clear, practical learning paths for wherever you are starting.</p>
  </section>

  <section aria-labelledby="course-list-heading">
    <h2 id="course-list-heading">All courses</h2>
    <?php if ($courses === []): ?>
      <p class="empty-state">There are no courses to display yet.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($courses as $course): ?>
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
</main>
<?php include __DIR__ . '/footer.php'; ?>
