<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile FROM RESOURCES WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM RESOURCES WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

$pageTitle = 'Delete resource';
require __DIR__ . '/header.php';
?>

  <div class="layout single">
    <main>
      <section>
        <h2>Delete resource</h2>
        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($resource['Title']) ?></strong>?</p>
        <form method="post">
          <button type="submit" class="btn-danger">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>