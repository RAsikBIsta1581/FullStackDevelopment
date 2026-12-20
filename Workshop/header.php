<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'GyanSagar') ?> | GyanSagar</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="images/logo.svg" alt="GyanSagar logo" class="logo">
      <div>
        <h1>GyanSagar</h1>
        <p class="tagline">Your ocean of knowledge for student learning</p>
      </div>
    </div>
    <nav aria-label="Main navigation">
      <ul class="nav-list">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#media">Media</a></li>
        <li><a href="add.php">Add resource</a></li>
      </ul>
    </nav>
  </header>