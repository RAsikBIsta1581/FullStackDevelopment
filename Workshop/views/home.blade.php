@extends('layout')

@section('title', 'Home')

@section('content')
  <div class="layout">
    <main>

      <section id="home" class="intro">
        <h2>Welcome to GyanSagar</h2>
        <p>GyanSagar brings together courses, tutorials and study resources in one place so you can learn at your own pace.</p>
        <p class="auth-buttons">
          @if ($username)
            <a href="logout.php" class="btn">Logout</a>
          @else
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn btn-outline">Register</a>
          @endif
        </p>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          @forelse ($courseCards as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p>No courses found.</p>
          @endforelse
        </div>
      </section>

      <section id="resources">
        <h2>Learning Resources</h2>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search resources" value="{{ $search }}">
          <select name="course">
            <option value="">All courses</option>
            @foreach ($courses as $c)
              <option value="{{ $c['CourseID'] }}" @if ((int) $c['CourseID'] === $selectedCourse) selected @endif>
                {{ $c['Title'] }}
              </option>
            @endforeach
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <p class="result-count">{{ $totalRecords }} resource(s) found</p>

        <div class="card-grid">
          @forelse ($resources as $resource)
            @include('partials.resource-card', ['resource' => $resource])
          @empty
            <p>No resources match your search.</p>
          @endforelse
        </div>

        <nav class="pagination" aria-label="Pages">
          @foreach ($pageLinks as $link)
            <a href="{{ $link['url'] }}">{{ $link['number'] }}</a>
          @endforeach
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
@endsection
