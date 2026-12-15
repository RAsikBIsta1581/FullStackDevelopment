
<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors        = [];
$title         = '';
$description   = '';
$resourceType  = '';
$courseId      = false;
$thumbnailFile = null;   // Part 2 sets this when an image is uploaded
$uploadedPath  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $resourceType = $_POST['resource_type'] ?? '';
    $courseId     = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    // ---- Validate on the server (lengths match the VARCHAR sizes) ----
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if (!in_array($resourceType, allowedResourceTypes(), true)) {
        $errors[] = 'Please choose a valid type.';
    }
    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM COURSES WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    // ---- Secure image upload ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }

    // ---- Save to the database ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO RESOURCES (Title, ResourceType, CourseID, Description, ThumbnailFile)
                 VALUES (:title, :type, :course, :description, :thumbnail)'
            );
            $stmt->execute([
                'title'       => $title,
                'type'        => $resourceType,
                'course'      => $courseId,
                'description' => $description === '' ? null : $description,
                'thumbnail'   => $thumbnailFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The courses for the dropdown
$courses = $pdo->query(
    'SELECT CourseID, Title FROM COURSES ORDER BY Title'
)->fetchAll();

$pageTitle  = 'Add resource';
$buttonText = 'Add resource';
require __DIR__ . '/header.php';
?>

  <div class="layout single">
    <main>
      <section>
        <h2>Add a resource</h2>
        <?php require __DIR__ . '/resource-form.php'; ?>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
