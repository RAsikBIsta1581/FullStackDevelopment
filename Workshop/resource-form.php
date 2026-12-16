<?php if ($errors): ?>
  <ul class="errors">
  <?php foreach ($errors as $error): ?>
    <li><?= htmlspecialchars($error) ?></li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">
  <label for="title">Resource Title</label>
  <input type="text" id="title" name="title"
         value="<?= htmlspecialchars($title) ?>" maxlength="100" required>
         
  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <label for="resource_type">Type</label>
  <select id="resource_type" name="resource_type">
    <option value="">-- Choose a type --</option>
    <?php foreach (allowedResourceTypes() as $type): ?>
      <option value="<?= htmlspecialchars($type) ?>"
        <?= $type === $resourceType ? 'selected' : '' ?>>
        <?= htmlspecialchars($type) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id">
    <option value="">-- Choose a course --</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['CourseID'] ?>"
        <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['Title']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="description">Description (optional)</label>
  <textarea id="description" name="description" rows="3" maxlength="255"><?= htmlspecialchars($description) ?></textarea>

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>

