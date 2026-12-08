
<?php

// Load functions.php
require_once 'functions.php';
require_once 'functions.php';


// TASK 2: Store learning resources in a PHP array

$featuredCourses = [

    [
        "title" => "HTML",
        "description" => "HTML is used to create the structure of websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Computer learning",
        "link" => "https://www.w3schools.com/html/",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "CSS",
        "description" => "CSS is used to style and design websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Web design",
        "link" => "https://www.w3schools.com/css/",
        "category" => [
            "Name" => "Web Design",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Learn programming and understand how computers work.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4",
        "alt" => "Programming code",
        "link" => "https://www.w3schools.com/python/",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];


// TASK 3: Use built-in array functions

// 3.1 Filter beginner courses
$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);


// 3.2 Generate course summaries
$courseSummaries = getCourseSummaries(
    $featuredCourses
);


// 3.3 Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning Hub</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->
    <header>

        <h1>Student Learning Hub</h1>

        <p>Learn, Explore and Grow</p>

    </header>


    <!-- Navigation -->
    <nav>

        <a href="#home">Home</a>

        <a href="#resources">Resources</a>

        <a href="#gallery">Gallery</a>

        <a href="#media">Media</a>

        <a href="#beginner">Beginner Courses</a>

    </nav>


    <main>

        <!-- Home -->
        <section id="home">

            <h2>Welcome to Student Learning Hub</h2>

            <p>
                Explore useful learning resources, improve your skills
                and discover something new every day.
            </p>

            <figure>

                <img class="main-image"
                     src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f"
                     alt="Students studying together">

                <figcaption>
                    Learn together and grow together.
                </figcaption>

            </figure>

        </section>


        <!-- TASK 2: Display all courses using foreach -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <p>Explore these resources to improve your knowledge.</p>

            <div class="resource-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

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

                        <p>
                            Category:
                            <?= htmlspecialchars($course['category']['Name']) ?>
                        </p>

                        <p>
                            Level:
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </p>

                        <p>
                            Duration:
                            <?= htmlspecialchars(formatDuration((int) $course['category']['Length'])) ?>
                        </p>

                        <a href="<?= htmlspecialchars($course['link']) ?>"
                           target="_blank"
                           rel="noopener noreferrer">

                            Learn <?= htmlspecialchars($course['title']) ?>

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- TASK 3.1: Beginner Courses -->
        <section id="beginner">

            <h2>Beginner Courses</h2>

            <p>Courses suitable for students who are just starting.</p>

            <div class="resource-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="card">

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

                        <p>
                            Level:
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- TASK 3.2: Course at a Glance -->
        <section id="course-summary">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- TASK 3.3: Total Study Time -->
        <section id="study-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:

                <strong>
                    <?= $totalWeeks ?> weeks
                </strong>
            </p>

        </section>


        <!-- Image Gallery -->
        <section id="gallery">

            <h2>Learning Gallery</h2>

            <p>Explore images related to technology and learning.</p>

            <div class="gallery">

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                        alt="Laptop and web development"
                    >

                    <figcaption>Web Development</figcaption>

                </figure>


                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                        alt="Computer technology"
                    >

                    <figcaption>Technology</figcaption>

                </figure>


                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1521737711867-e3b97375f902"
                        alt="People learning together"
                    >

                    <figcaption>Team Learning</figcaption>

                </figure>

            </div>

        </section>


        <!-- Video and Audio -->
        <section id="media">

            <h2>Learning Media</h2>

            <p>Watch a video and listen to audio.</p>

            <h3>Educational Video</h3>

            <video controls width="100%">

                <source
                    src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                    type="video/mp4"
                >

                Your browser does not support video.

            </video>


            <h3>Educational Audio</h3>

            <audio controls>

                <source
                    src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                    type="audio/mpeg"
                >

                Your browser does not support audio.

            </audio>

        </section>


        <!-- Study Tip -->
        <aside>

            <h2>Study Tip</h2>

            <p>
                Make a study schedule, practise regularly and take breaks
                to help you learn better.
            </p>

        </aside>

    </main>


    <!-- Footer -->
    <footer>

        <p>Student Learning Hub | 2026</p>

        <p>Created by a Computer Science Student</p>

    </footer>

</body>

</html>
