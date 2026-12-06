
<?php
  require_once "functions.php";
  $pageTitle = "Student Learning Platform";

  $features = [
    ["Short Lessons", "Learn in 10 minutes a day.",
     "localvideo", "Photos/video.mp4", "Short lesson video"],
    ["Practice", "Try quick exercises as you learn.",
     "image", "Photos/practice.jpeg", "Student practicing"],
    ["Free Access", "All materials are free for students.",
     "image", "Photos/freeAccess.jpeg", "Free learning materials"],
  ];


  $featuredCourses = [
    [
      "title"       => "Programming",
      "description" => "Variables, loops and functions.",
      "image"       => "https://i.pinimg.com/1200x/39/de/a6/39dea6832eb68b1bf701cb76bb1b6ed4.jpg",
      "alt"         => "Laptop, notes and coffee on a study desk",
      "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title"       => "Data Basics",
      "description" => "Read and understand data.",
      "image"       => "https://i.pinimg.com/736x/98/cf/c6/98cfc6d00332ee28072d98c747f8234f.jpg",
      "alt"         => "A hand touching a data analysis dashboard",
      "category"    => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title"       => "AI Fundamentals",
      "description" => "How modern AI works.",
      "image"       => "https://i.pinimg.com/736x/0a/e2/8f/0ae28f3610d706df41d8b092a5ebc9bb.jpg",
      "alt"         => "A roadmap poster for learning AI",
      "category"    => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);

  include "header.php";
?>
  <main>

    <section class="hero" id="top">
      <div class="hero-text">
        <h1>Learn skills that<br>move your career forward</h1>
        <p>Simple lessons, clear goals and free resources made for students.</p>
        <a class="btn" href="#courses">Explore Courses</a>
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
            <?php foreach ($featuredCourses as $course): ?>
              <article>
                <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
                <h3><?= e($course["title"]) ?></h3>
                <p><?= e($course["description"]) ?></p>
                <span><?= e($course["category"]["Level"]) ?></span>
                <span><?= e(formatDuration((int) $course["category"]["Length"])) ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="beginner">
          <h2>Beginner Courses</h2>
          <div class="cards">
            <?php foreach ($beginnerCourses as $course): ?>
              <article>
                <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
                <h3><?= e($course["title"]) ?></h3>
                <p><?= e($course["description"]) ?></p>
                <span><?= e($course["category"]["Level"]) ?></span>
                <span><?= e(formatDuration((int) $course["category"]["Length"])) ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="glance">
          <h2>Course at a glance</h2>
          <ul class="glance">
            <?php foreach ($courseSummaries as $line): ?>
              <li><?= e($line) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="total">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
        </section>

      </div>

    </div>
  </main>

<?php include "footer.php"; ?>