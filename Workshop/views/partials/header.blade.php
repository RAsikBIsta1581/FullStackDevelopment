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
        @if ($username)
          <li class="hello">Hello, {{ $username }}</li>
          <li><a href="logout.php">Logout</a></li>
        @else
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        @endif
      </ul>
    </nav>
  </header>
