<article class="card">
  @if ($course['ImageFile'])
    <img src="{{ $course['ImageFile'] }}" alt="{{ $course['ImageAlt'] ?? '' }}">
  @endif
  <h3>{{ $course['Title'] }}</h3>
  <p>{{ $course['Description'] }}</p>
  <span class="badge">{{ $course['LevelName'] }}</span>
  <span class="duration">{{ formatDuration($course['DurationWeeks']) }}</span>
</article>
