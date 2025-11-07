<?php
require "constant.php";

$courses = [
    [
        "name" => "Vue JS Course",
        "fees" => 10000,
        "chapters" => 12,
        "lessons" => 29
    ],
    [
        "name" => "Laravel Course",
        "fees" => 20000,
        "chapters" => 30,
        "lessons" => 29
    ],
    [
        "name" => "PHP Course",
        "fees" => 5000,
        "chapters" => 40,
        "lessons" => 29
    ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Course Card</title>
    <style>
        :root {
            font-family: "Segoe UI", system-ui, sans-serif;
            color: #1f2933;
            background: #f4f6f8;
        }

        body {
            margin: 0;
            display: grid;
            place-items: center;
            min-height: 100vh;
        }

        .course-card {
            width: 320px;
            padding: 24px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            display: grid;
            gap: 16px;
        }

        .course-card__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .course-card__title {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
        }

        .course-card__price {
            padding: 6px 12px;
            border-radius: 999px;
            background: #2563eb1a;
            color: #2563eb;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .course-card__meta {
            display: grid;
            gap: 10px;
            font-size: 0.95rem;
        }

        .course-card__meta-row {
            display: flex;
            justify-content: space-between;
            color: #52606d;
        }

        .course-card__meta-label {
            font-weight: 500;
        }
    </style>
</head>

<body>
    <h1><?php echo $title; ?></h1>
    <?php foreach ($courses as $course) { ?>
        <article class="course-card">
            <header class="course-card__header">
                <h2 class="course-card__title"><?php echo $course['name']; ?></h2>
                <span class="course-card__price">$<?php echo $course['fees']; ?></span>
            </header>

            <section class="course-card__meta">
                <div class="course-card__meta-row">
                    <span class="course-card__meta-label">Chapters</span>
                    <span><?php echo $course['chapters']; ?></span>
                </div>
                <div class="course-card__meta-row">
                    <span class="course-card__meta-label">Lessons</span>
                    <span><?php echo $course['lessons']; ?></span>
                </div>
            </section>
        </article>
    <?php } ?>
</body>

</html>