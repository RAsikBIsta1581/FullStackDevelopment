<?php
  require_once 'functions.php';
  require_once 'functions.php'; // loaded twice on purpose: require_once prevents "function already defined" errors

  $featuredCourses = [
    [
      "title" => "HTML Fundamentals",
      "description" => "Learn semantic markup, forms, media and accessibility.",
      "image" => "images/html.svg",
      "alt" => "HTML course banner",
      "category" => ["Level" => "Beginner", "Length" => 4]
    ],
    [
      "title" => "CSS Layout Mastery",
      "description" => "Flexbox, Grid and responsive design step by step.",
      "image" => "images/css.svg",
      "alt" => "CSS course banner",
      "category" => ["Level" => "Beginner", "Length" => 5]
    ],
    [
      "title" => "PHP for the Web",
      "description" => "Arrays, functions and server-side programming.",
      "image" => "images/php.svg",
      "alt" => "PHP course banner",
      "category" => ["Level" => "Intermediate", "Length" => 6]
    ],
    [
      "title" => "JavaScript Essentials",
      "description" => "Add interactivity and logic to your web pages.",
      "image" => "images/js.svg",
      "alt" => "JavaScript course banner",
      "category" => ["Level" => "Intermediate", "Length" => 1]
    ],
    [
      "title" => "MySQL Databases",
      "description" => "Design tables and write CRUD queries.",
      "image" => "images/sql.svg",
      "alt" => "MySQL course banner",
      "category" => ["Level" => "Advanced", "Length" => 3]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GyanSagar | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="images/logo.svg" alt="GyanSagar logo" class="logo">
      <div>
        <h1>GyanSagar</h1>
        <p class="tagline">Your one-stop student learning resource platform</p>
      </div>
    </div>
    <nav aria-label="Main navigation">
      <ul class="nav-list">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="layout">
    <main>

      <section id="home" class="intro">
        <h2>Welcome to GyanSagar</h2>
        <p>GyanSagar brings together courses, tutorials, study guides and multimedia lessons in one place so you can learn at your own pace.</p>
        <figure>
          <img src="images/study.svg" alt="Illustration promoting study tips">
          <figcaption>Figure 1: Smart study habits start with the right resources.</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <article class="resource-article">
          <h3>Recommended Reading</h3>
          <ul>
            <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a> – the web reference</li>
            <li><a href="https://www.w3schools.com" target="_blank" rel="noopener">W3Schools</a> – quick tutorials</li>
            <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">CSS Grid Guide</a></li>
            <li><a href="https://flexboxfroggy.com" target="_blank" rel="noopener">Flexbox Froggy</a> – learn by playing</li>
          </ul>
        </article>
        <article class="resource-article">
          <h3>Weekly Study Plan</h3>
          <ol>
            <li>Watch the lecture video</li>
            <li>Complete the tutorial exercises</li>
            <li>Build the workshop project</li>
            <li>Review and push your code to GitHub</li>
          </ol>
        </article>
      </section>

      <section id="media">
        <h2>Multimedia Lessons</h2>
        <div class="media-row">
          <figure>
            <video controls width="320" poster="images/hero.svg">
              <source src="media/intro.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video: Introduction to GyanSagar</figcaption>
          </figure>
          <figure>
            <audio controls>
              <source src="media/podcast.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <figcaption>Audio: Study tips podcast</figcaption>
          </figure>
        </div>
      </section>

    </main>

    <aside id="announcements">
      <h2>Announcements</h2>
      <ul>
        <li><strong>Mon:</strong> Tutorial sessions begin.</li>
        <li><strong>Fri:</strong> Workshop submission deadline.</li>
      </ul>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#courses">Browse courses</a></li>
        <li><a href="#resources">Study resources</a></li>
        <li><a href="#media">Watch &amp; listen</a></li>
      </ul>
    </aside>
  </div>

  <footer id="contact" class="site-footer">
    <div>
      <h3>GyanSagar</h3>
      <p>Learning resources for every student.</p>
    </div>
    <div>
      <h3>Contact</h3>
      <p>Email: support@gyansagar.example</p>
      <p>Kathmandu, Nepal</p>
    </div>
    <div>
      <h3>Explore</h3>
      <p><a href="#courses">Courses</a></p>
      <p><a href="#resources">Resources</a></p>
    </div>
    <p class="copyright">&copy; 2026 GyanSagar. All rights reserved.</p>
  </footer>

</body>
</html>