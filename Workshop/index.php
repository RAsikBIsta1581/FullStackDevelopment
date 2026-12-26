<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require 'blade.php';

$search   = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 6;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM RESOURCES r
              INNER JOIN COURSES c ON r.CourseID = c.CourseID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Description, r.ResourceType,
               c.Title AS CourseName, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

$courses = $pdo->query(
    'SELECT CourseID, Title FROM COURSES ORDER BY Title'
)->fetchAll();

$courseCards = $pdo->query(
    'SELECT c.CourseID, c.Title, c.Description, c.DurationWeeks, l.LevelName,
            c.ImageFile, c.ImageAlt
     FROM COURSES c
     INNER JOIN LEVELS l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
)->fetchAll();

$pageLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($courseId !== false && $courseId > 0) {
        $linkParams['course'] = $courseId;
    }
    $pageLinks[] = [
        'number' => $i,
        'url'    => 'index.php?' . http_build_query($linkParams),
    ];
}
$selectedCourse = ($courseId !== false && $courseId > 0) ? $courseId : 0;

echo $blade->run('home', [
    'courseCards'    => $courseCards,
    'courses'        => $courses,
    'resources'      => $resources,
    'search'         => $search,
    'selectedCourse' => $selectedCourse,
    'totalRecords'   => $totalRecords,
    'pageLinks'      => $pageLinks,
]);