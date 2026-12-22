<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search   = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 6;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM RESOURCES r
              INNER JOIN COURSES c ON r.CourseID = c.CourseID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Description, r.ResourceType,
               c.Title AS CourseName, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

$courses = $pdo->query(
    'SELECT CourseID, Title FROM COURSES ORDER BY Title'
)->fetchAll();

$courseCards = $pdo->query(
    'SELECT c.CourseID, c.Title, c.Description, c.DurationWeeks, l.LevelName,
            c.ImageFile, c.ImageAlt
     FROM COURSES c
     INNER JOIN LEVELS l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
)->fetchAll();

$pageTitle = 'Home';
?>

<?php require __DIR__ . '/header.php'; ?>

  <div class="layout">
    <main>

      <section id="home" class="intro">
        <h2>Welcome to GyanSagar</h2>
        <p>GyanSagar brings together courses, tutorials and study resources in one place so you can learn at your own pace.</p>
        <p class="auth-buttons">
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="btn">Logout</a>
          <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn btn-outline">Register</a>
          <?php endif; ?>
        </p>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <?php if (!$courseCards): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($courseCards as $course): ?>
          <article class="card">
            <?php if (!empty($course['ImageFile'])): ?>
              <img src="<?= htmlspecialchars($course['ImageFile']) ?>"
                   alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($course['Title']) ?></h3>
            <p><?= htmlspecialchars($course['Description']) ?></p>
            <span class="badge"><?= htmlspecialchars($course['LevelName']) ?></span>
            <span class="duration"><?= formatDuration($course['DurationWeeks']) ?></span>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="resources">
        <h2>Learning Resources</h2>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search resources"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="course">
            <option value="">All courses</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int) $c['CourseID'] ?>"
                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['Title']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <p class="result-count"><?= $totalRecords ?> resource(s) found</p>
        <div class="card-grid">
          <?php if (!$resources): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($resources as $row): ?>
          <article class="card">
            <?php if (!empty($row['ThumbnailFile'])): ?>
              <img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                   alt="<?= htmlspecialchars($row['Title']) ?>">
            <?php else: ?>
              <img src="images/placeholder.svg" alt="">
            <?php endif; ?>
            <h3><?= htmlspecialchars($row['Title']) ?></h3>
            <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
            <p><strong><?= htmlspecialchars($row['CourseName']) ?></strong></p>
            <span class="badge"><?= htmlspecialchars($row['ResourceType']) ?></span>
            <div class="card-actions">
              <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <nav class="pagination" aria-label="Pages">
        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            $linkParams = ['page' => $i];
            if ($search !== '') {
                $linkParams['q'] = $search;
            }
            if ($courseId !== false && $courseId > 0) {
                $linkParams['course'] = $courseId;
            }
            $url = 'index.php?' . http_build_query($linkParams);
            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
        }
        ?>
        </nav>
      </section>

      <section id="media">
        <h2>Multimedia Lessons</h2>
        <div class="media-row">
          <figure>
            <video controls poster="images/logo.svg">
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
      <h2>Quick Links</h2>
      <ul>
        <li><a href="add.php">Add a resource</a></li>
        <li><a href="#courses">Browse courses</a></li>
        <li><a href="#resources">Search resources</a></li>
        <li><a href="#media">Watch &amp; listen</a></li>
      </ul>
    </aside>
  </div>

<?php require __DIR__ . '/footer.php'; ?>