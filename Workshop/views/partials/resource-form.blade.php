@if ($errors)
  <ul class="errors">
    @foreach ($errors as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form method="post" enctype="multipart/form-data" class="form">
  <label for="title">Resource Title</label>
  <input type="text" id="title" name="title"
         value="{{ $title }}" maxlength="100" required>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <label for="resource_type">Type</label>
  <select id="resource_type" name="resource_type">
    <option value="">-- Choose a type --</option>
    @foreach ($types as $type)
      <option value="{{ $type }}" @if ($type === $resourceType) selected @endif>
        {{ $type }}
      </option>
    @endforeach
  </select>

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id">
    <option value="">-- Choose a course --</option>
    @foreach ($courses as $c)
      <option value="{{ $c['CourseID'] }}" @if ((int) $c['CourseID'] === $courseId) selected @endif>
        {{ $c['Title'] }}
      </option>
    @endforeach
  </select>

  <label for="description">Description (optional)</label>
  <textarea id="description" name="description" rows="3" maxlength="255">{{ $description }}</textarea>

  <button type="submit">{{ $buttonText }}</button>
  <a href="index.php">Cancel</a>
</form>
