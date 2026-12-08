<?php

require_once 'functions.php';

$featuredCourses = [

[
    "title" => "Web Development",
    "description" => "Learn HTML and CSS basics.",
    "image" => "html.webp",
    "alt" => "HTML and CSS learning",
    "category" => [
        "Level" => "Beginner",
        "Length" => 4
    ]
],

[
    "title" => "Programming",
    "description" => "Learn Java and Python programming.",
    "image" => "programming.jpg",
    "alt" => "Programming tutorial",
    "category" => [
        "Level" => "Beginner",
        "Length" => 6
    ]
],

[
    "title" => "Database Systems",
    "description" => "Learn SQL and database concepts.",
    "image" => "database.jpg",
    "alt" => "Database learning",
    "category" => [
        "Level" => "Intermediate",
        "Length" => 5
    ]
]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

            <img src="<?= $course["image"] ?>"
                 alt="<?= $course["alt"] ?>">

            <h3><?= $course["title"] ?></h3>

            <p><?= $course["description"] ?></p>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<section>

    <h2>Beginner Courses</h2>

    <div class="cards">

        <?php foreach ($beginnerCourses as $course): ?>

        <article>

            <h3><?= $course["title"] ?></h3>

            <p><?= $course["description"] ?></p>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<section>

    <h2>Course At A Glance</h2>

    <ul>

        <?php foreach ($courseSummaries as $summary): ?>

        <li><?= $summary ?></li>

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

        <img src="students.jpg"
             alt="Students studying together">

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
        <source src="tutorial.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

</section>

<section>

    <h2>Audio Learning</h2>

    <audio controls>
        <source src="lesson.mp3" type="audio/mpeg">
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

</div>

<aside>

    <h2>Quick Links</h2>

    <ul>
        <li><a href="#">Moodle</a></li>
        <li><a href="#">Library</a></li>
        <li><a href="#">Student Portal</a></li>
        <li><a href="#">Help Desk</a></li>
    </ul>

</aside>

</main>

<footer>
    <p>© 2026 Student Learning Resource Platform</p>
</footer>

</body>

</html>