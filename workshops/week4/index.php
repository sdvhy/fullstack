<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');

$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = '
    FROM Resource r
    INNER JOIN Course c
    ON r.CourseID = c.CourseID
';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = '
    SELECT
        r.ResourceID,
        r.Title,
        r.ResourceType,
        r.ThumbnailFile,
        c.Title AS CourseName
'
. $fromSql
. $whereSql
. ' ORDER BY r.ResourceID DESC
    LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(
    ':limit',
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$resources = $stmt->fetchAll();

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
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Learning Resource Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Student Learning Resource Platform</h1>
    <p>Learning resources for students</p>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="add.php">Add Resource</a></li>
    </ul>
</nav>

<main class="container">

<div class="content">

<section class="full">

    <h2>Welcome</h2>

    <p>
        Welcome to the Student Learning Resource Platform.
        Students can access learning materials and resources.
    </p>

</section>

<section id="resources" class="full">

    <h2>Study Resources</h2>

    <form method="get" action="index.php">

        <input
            type="search"
            name="q"
            placeholder="Search resources"
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="course">

            <option value="">All Courses</option>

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

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>

    </form>

    <div class="cards">

        <?php if (!$resources): ?>

            <p>No records found.</p>

        <?php endif; ?>

        <?php foreach ($resources as $row): ?>

            <article>

                <?php if (!empty($row['ThumbnailFile'])): ?>

                    <img
                        src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                        alt="<?= htmlspecialchars($row['Title']) ?>"
                    >

                <?php endif; ?>

                <h3>
                    <?= htmlspecialchars($row['Title']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($row['ResourceType'] ?? '') ?>
                </p>

                <p>
                    Course:
                    <?= htmlspecialchars($row['CourseName']) ?>
                </p>

                <a href="edit.php?id=<?= (int)$row['ResourceID'] ?>">
                    Edit
                </a>

                <a href="delete.php?id=<?= (int)$row['ResourceID'] ?>">
                    Delete
                </a>

            </article>

        <?php endforeach; ?>

    </div>

    <div class="pagination">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php

            $linkParams = ['page' => $i];

            if ($search !== '') {
                $linkParams['q'] = $search;
            }

            if ($courseId !== false && $courseId > 0) {
                $linkParams['course'] = $courseId;
            }

            $url = 'index.php?' .
                http_build_query($linkParams);

            ?>

            <a href="<?= htmlspecialchars($url) ?>">
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </div>

</section>

</div>

<aside>

    <h2>Quick Links</h2>

    <ul>
        <li><a href="index.php">Resources</a></li>
        <li><a href="add.php">Add Resource</a></li>
    </ul>

</aside>

</main>

<footer>
    <p>© 2026 Student Learning Resource Platform</p>
</footer>

</body>

</html>