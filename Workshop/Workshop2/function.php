
<?php
$siteName = "LearnSimple";

$nav = [
  "courses.php"   => "Courses",
  "media.php"     => "Watch & Listen",
  "resources.php" => "Resources",
];

$features = [
  ["Short Lessons", "Learn in 10 minutes a day.",
   "localvideo", "Photos/video.mp4", "Short lesson video"],
  ["Practice", "Try quick exercises as you learn.",
   "image", "Photos/practice.jpeg", "Student practicing"],
  ["Free Access", "All materials are free for students.",
   "image", "Photos/freeAccess.jpeg", "Free learning materials"],
];

$courses = [
  ["Programming", "Variables, loops and functions.",
   "https://i.pinimg.com/1200x/39/de/a6/39dea6832eb68b1bf701cb76bb1b6ed4.jpg"],
  ["Data Basics", "Read and understand data.",
   "https://i.pinimg.com/736x/98/cf/c6/98cfc6d00332ee28072d98c747f8234f.jpg"],
  ["AI Fundamentals", "How modern AI works.",
   "https://i.pinimg.com/736x/0a/e2/8f/0ae28f3610d706df41d8b092a5ebc9bb.jpg"],
];

$resources = [
  "Coursera"  => "https://coursera.org",
  "W3Schools" => "https://www.w3schools.com",
];



function e($text) {
  return htmlspecialchars($text);
}

function currentYear() {
  return date("Y");
}