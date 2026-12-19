<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$courseStmt = $pdo->query(
    "SELECT CourseID, Title, Description, Level, Length
     FROM Course
     ORDER BY CourseID"
);

$courses = $courseStmt->fetchAll();

$featuredCourses = [];

foreach ($courses as $course) {

    $image = "html.webp";
    $alt = "HTML and CSS learning";

    if ($course["Title"] === "Programming") {
        $image = "programming.jpg";
        $alt = "Programming tutorial";
    }

    if ($course["Title"] === "Database Systems") {
        $image = "database.jpg";
        $alt = "Database learning";
    }

    $featuredCourses[] = [
        "title" => $course["Title"],
        "description" => $course["Description"],
        "image" => $image,
        "alt" => $alt,
        "category" => [
            "Level" => $course["Level"],
            "Length" => (int)$course["Length"]
        ]
    ];
}

$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);


// Week 4 search and filtering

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
    $where[] = "r.Title LIKE :search";
    $params['search'] = "%" . $search . "%";
}

if ($courseId !== false && $courseId > 0) {
    $where[] = "r.CourseID = :course";
    $params['course'] = $courseId;
}

$whereSql = $where
    ? " WHERE " . implode(" AND ", $where)
    : "";

$fromSql = "
    FROM Resource r
    INNER JOIN Course c
    ON r.CourseID = c.CourseID
";

$count = $pdo->prepare(
    "SELECT COUNT(*)" . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = "
    SELECT
        r.ResourceID,
        r.Title,
        r.ResourceType,
        r.ThumbnailFile,
        c.Title AS CourseName
"
. $fromSql
. $whereSql
. " ORDER BY r.ResourceID DESC
    LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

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
            <li><a href="#home">Home</a></li>
            <li><a href="#subjects">Subjects</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#announcements">Announcements</a></li>
            <li><a href="add.php">Add Resource</a></li>
        </ul>
    </nav>

    <main class="container">

        <div class="content">

            <section id="home" class="full">

                <h2>Welcome</h2>

                <p>
                    Welcome to the Student Learning Resource Platform.
                    Students can access learning materials, tutorials,
                    videos and study resources.
                </p>

            </section>


            <section id="subjects">

                <h2>Available Subjects</h2>

                <div class="cards">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article>

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <section>

                <h2>Beginner Courses</h2>

                <div class="cards">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article>

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <section>

                <h2>Course At A Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= htmlspecialchars($summary) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <section>

                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= formatDuration($totalWeeks); ?>
                </p>

            </section>


            <section id="resources">

                <h2>Study Resources</h2>

                <figure>

                    <img
                        src="students.jpg"
                        alt="Students studying together"
                    >

                    <figcaption>
                        Students using online learning resources.
                    </figcaption>

                </figure>

                <h3>Useful Resources</h3>

                <ul>
                    <li><a href="#">Lecture Notes</a></li>
                    <li><a href="#">Past Papers</a></li>
                    <li><a href="#">Tutorial Sheets</a></li>
                    <li><a href="#">Lab Exercises</a></li>
                </ul>

            </section>


            <section>

                <h2>Video Tutorial</h2>

                <video controls width="100%">

                    <source
                        src="tutorial.mp4"
                        type="video/mp4"
                    >

                    Your browser does not support the video tag.

                </video>

            </section>


            <section>

                <h2>Audio Learning</h2>

                <audio controls>

                    <source
                        src="lesson.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support the audio tag.

                </audio>

            </section>


            <section id="announcements" class="full">

                <h2>Announcements</h2>

                <article>
                    <h3>Workshop Deadline</h3>
                    <p>Submit your workshop before the deadline.</p>
                </article>

                <article>
                    <h3>New Study Materials</h3>
                    <p>Additional resources have been uploaded.</p>
                </article>

            </section>


            <section class="full">

                <h2>Manage Learning Resources</h2>

                <p>
                    Search, add, edit and delete learning resources.
                </p>

                <p>
                    <a href="add.php">Add New Resource</a>
                </p>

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
                <li><a href="#">Moodle</a></li>
                <li><a href="#">Library</a></li>
                <li><a href="#">Student Portal</a></li>
                <li><a href="#">Help Desk</a></li>
                <li><a href="add.php">Add Resource</a></li>
            </ul>

        </aside>

    </main>


    <footer>
        <p>© 2026 Student Learning Resource Platform</p>
    </footer>

</body>

</html>