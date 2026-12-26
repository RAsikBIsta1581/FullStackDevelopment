<article class="card">
  @if ($resource['ThumbnailFile'])
    <img src="uploads/{{ $resource['ThumbnailFile'] }}" alt="{{ $resource['Title'] }}">
  @else
    <img src="images/placeholder.svg" alt="">
  @endif
  <h3>{{ $resource['Title'] }}</h3>
  <p>{{ $resource['Description'] ?? '' }}</p>
  <p><strong>{{ $resource['CourseName'] }}</strong></p>
  <span class="badge">{{ $resource['ResourceType'] }}</span>
  <div class="card-actions">
    <a href="edit.php?id={{ $resource['ResourceID'] }}">Edit</a>
    <a href="delete.php?id={{ $resource['ResourceID'] }}">Delete</a>
  </div>
</article>
