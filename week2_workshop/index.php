
<?php

require_once 'functions.php';
require_once 'functions.php';


// Featured Courses Array
$featuredCourses = [

    [
        "title" => "HTML",
        "description" => "Learn the basics of website development and create your first web pages.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=600",
        "alt" => "Website development workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "CSS",
        "description" => "Learn how to design, style and create attractive responsive websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer showing web development work",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Improve your coding knowledge and develop logical problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Student learning programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "PHP Development",
        "description" => "Learn server-side programming and create dynamic websites using PHP.",
        "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];


// Get beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");


// Get course summaries
$courseSummaries = getCourseSummaries($featuredCourses);


// Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


    <!-- Header -->

    <header>

        <h1>StudyHub</h1>

        <p>Student Learning Resource Platform</p>

    </header>


    <!-- Navigation -->

    <nav>

        <a href="#home">Home</a>

        <a href="#courses">Courses</a>

        <a href="#resources">Resources</a>

        <a href="#media">Media</a>

    </nav>


    <main id="home">


        <!-- Welcome Section -->

        <section>

            <h2>Welcome to StudyHub</h2>

            <p>Learn new skills and improve your knowledge with our study materials.</p>

        </section>


        <!-- Our Courses Section -->

        <section id="courses">

            <h2>Our Courses</h2>


            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <span>
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>

                    <p>
                        Duration:
                        <?= formatDuration((int) $course["category"]["Length"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>


        <!-- Beginner Courses Section -->

        <section id="beginner">

            <h2>Beginner Courses</h2>

            <div class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>"
                        >

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <span>
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </span>

                        <p>
                            Duration:
                            <?= formatDuration((int) $course["category"]["Length"]) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course at a Glance -->

        <section id="course-glance">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= htmlspecialchars($summary) ?></li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time -->

        <section id="total-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <strong><?= $totalWeeks ?> weeks</strong>
            </p>

        </section>


        <!-- Learning Environment -->

        <section>

            <h2>Learning Environment</h2>

            <figure>

                <img
                    src="https://images.pexels.com/photos/8197534/pexels-photo-8197534.jpeg"
                    alt="Teacher Explaining Topic"
                >

                <figcaption>Teacher Explaining Topic.</figcaption>

            </figure>


            <figure>

                <img
                    src="https://images.pexels.com/photos/6929180/pexels-photo-6929180.jpeg"
                    alt="One-on-one session"
                >

                <figcaption>One-on-one session.</figcaption>

            </figure>

        </section>


        <!-- Study Resources -->

        <section id="resources">

            <h2>Study Resources</h2>

            <ul>

                <li>
                    <a href="https://www.w3schools.com/html/">
                        HTML Tutorial
                    </a>
                </li>

                <li>
                    <a href="https://www.w3schools.com/css/">
                        CSS Tutorial
                    </a>
                </li>

                <li>
                    <a href="https://www.w3schools.com/">
                        Programming Resources
                    </a>
                </li>

            </ul>

        </section>


        <!-- Learning Media -->

        <section id="media">

            <h2>Learning Media</h2>

            <h3>Educational Video</h3>

            <video width="300" controls>

                <source
                    src="https://www.pexels.com/download/video/6985338/"
                    type="video/mp4"
                >

                Your browser does not support video.

            </video>


            <h3>Educational Audio</h3>

            <audio controls>

                <source
                    src="https://pixabay.com/music/corporate-tutorial-tutorial-music-562847/"
                    type="audio/mpeg"
                >

                Your browser does not support audio.

            </audio>

        </section>


        <!-- Announcements -->

        <aside>

            <h2>Announcements</h2>

            <p>Keep practising and complete your daily lessons.</p>

        </aside>


    </main>


    <!-- Footer -->

    <footer>

        <p>© 2026 StudyHub. All Rights Reserved.</p>

    </footer>


</body>

</html>
