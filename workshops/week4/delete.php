<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile
     FROM Resource
     WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Resource
             WHERE ResourceID = :id'
        );

        $del->execute(['id' => $id]);

        if (!empty($resource['ThumbnailFile'])) {

            $path = __DIR__ . '/uploads/' .
                basename($resource['ThumbnailFile']);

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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Student Learning Resource Platform</h1>
    <p>Delete Resource</p>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="add.php">Add Resource</a></li>
    </ul>
</nav>

<main>

    <section>

        <h2>Delete Confirmation</h2>

        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong>
                <?= htmlspecialchars($resource['Title']) ?>
            </strong>?
        </p>

        <form method="post">

            <button type="submit">
                Yes, Delete
            </button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

<footer>
    <p>© 2026 Student Learning Resource Platform</p>
</footer>

</body>
</html>