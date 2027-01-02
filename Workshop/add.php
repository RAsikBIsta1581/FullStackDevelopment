<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require 'blade.php';

$errors        = [];
$title         = '';
$description   = '';
$resourceType  = '';
$courseId      = false;
$thumbnailFile = null; 
$uploadedPath  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $resourceType = $_POST['resource_type'] ?? '';
    $courseId     = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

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

    $maxSize = 2 * 1024 * 1024; 
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']); 
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }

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
                'thumbnail'   => $thumbnailFile, 
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); 
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses = $pdo->query(
    'SELECT CourseID, Title FROM COURSES ORDER BY Title'
)->fetchAll();

echo $blade->run('add', [
    'errors'       => $errors,
    'title'        => $title,
    'description'  => $description,
    'resourceType' => $resourceType,
    'courseId'     => $courseId,
    'courses'      => $courses,
    'types'        => allowedResourceTypes(),
    'buttonText'   => 'Add resource',
]);