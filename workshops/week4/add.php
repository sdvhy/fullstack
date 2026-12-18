<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];

$title = '';
$resourceType = '';
$courseId = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be under 100 characters.';
    }

    if (mb_strlen($resourceType) > 50) {
        $errors[] = 'Resource type must be under 50 characters.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*)
             FROM Course
             WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null &&
        (!isset($file['error']) || is_array($file['error']))) {
        $errors[] = 'Invalid upload.';
        $file = null;
    }

    if ($file !== null &&
        $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large. Maximum 2 MB.';
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $thumbnailFile =
            bin2hex(random_bytes(16)) .
            '.' . $allowed[$mime];

        $uploadedPath =
            __DIR__ . '/uploads/' . $thumbnailFile;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadedPath
        )) {
            $errors[] = 'Image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                 (Title, CourseID, ResourceType, ThumbnailFile)
                 VALUES
                 (:title, :course, :type, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'course' => $courseId,
                'type' => $resourceType,
                'thumbnail' => $thumbnailFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($uploadedPath !== null &&
                is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved.';
        }
    }
}

$courses = $pdo->query(
    'SELECT CourseID, Title
     FROM Course
     ORDER BY Title'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Add Resource</h1>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="add.php">Add Resource</a></li>
    </ul>
</nav>

<main>

<section>

    <h2>Add New Resource</h2>

    <?php if ($errors): ?>

        <ul class="errors">

            <?php foreach ($errors as $error): ?>

                <li>
                    <?= htmlspecialchars($error) ?>
                </li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Title</label>

        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
        >

        <label for="resource_type">Resource Type</label>

        <input
            type="text"
            id="resource_type"
            name="resource_type"
            value="<?= htmlspecialchars($resourceType) ?>"
        >

        <label for="course_id">Course</label>

        <select id="course_id" name="course_id">

            <option value="">Choose Course</option>

            <?php foreach ($courses as $c): ?>

                <option
                    value="<?= (int)$c['CourseID'] ?>"
                    <?= (int)$c['CourseID'] === $courseId
                        ? 'selected'
                        : '' ?>
                >
                    <?= htmlspecialchars($c['Title']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Add Resource</button>

    </form>

</section>

</main>

<footer>
    <p>© 2026 Student Learning Resource Platform</p>
</footer>

</body>
</html>