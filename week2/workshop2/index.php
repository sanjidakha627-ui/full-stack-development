
<?php

$featuredCourses = [

    [
        "title" => "Computer Programming",
        "description" => "Learn programming languages and develop coding skills.",
        "image" => "libraryimage.jpg.jpg",
        "alt" => "Library books",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ],

    [
        "title" => "Science",
        "description" => "Explore scientific concepts and understand the world.",
        "image" => "studentreading.jpg.jpg",
        "alt" => "Student reading books",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4"
        ]
    ],

    [
        "title" => "Digital Technology",
        "description" => "Discover modern technologies and their applications.",
        "image" => "libraryimage.jpg.jpg",
        "alt" => "Educational technology books",
        "category" => [
            "Level" => "Advanced",
            "Length" => "5"
        ]
    ]

];

// Filter Beginner Courses
$beginnerCourses = array_filter(
    $featuredCourses,
    fn($course) => $course["category"]["Level"] === "Beginner"
);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Online Education Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Online Learning Hub</h1>
        <p>Discover Knowledge and Build Your Future!</p>
    </header>

    <hr>

    <nav>
        <a href="#home">Home</a> |
        <a href="#courses">Our Courses</a> |
        <a href="#beginner">Beginner Courses</a> |
        <a href="#resources">Resources</a> |
        <a href="#media">Multimedia</a> |
        <a href="#about">About Us</a>
    </nav>

    <hr>

    <main>

        <!-- Home Section -->
        <section id="home">

            <h2>Welcome to Our Learning Hub!</h2>

            <p>
                Explore our online learning platform where students
                can develop new skills, gain knowledge and improve
                their educational experience.
            </p>

            <img src="libraryimage.jpg.jpg"
                 alt="Library books"
                 width="300">

        </section>

        <hr>

        <!-- Available Courses Section -->
        <section id="courses">

            <h2>Available Courses</h2>

            <?php foreach ($featuredCourses as $course): ?>

                <article>

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                         alt="<?= htmlspecialchars($course["alt"]) ?>"
                         width="200">

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                        weeks
                    </p>

                </article>

            <?php endforeach; ?>

        </section>

        <hr>

        <!-- Beginner Courses Section -->
        <section id="beginner">

            <h2>Beginner Courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                         alt="<?= htmlspecialchars($course["alt"]) ?>"
                         width="200">

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                        weeks
                    </p>

                </article>

            <?php endforeach; ?>

        </section>

        <hr>

        <!-- Educational Resources Section -->
        <section id="resources">

            <h2>Educational Resources</h2>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/">
                        Programming Tutorials
                    </a>
                </li>

                <li>
                    <a href="https://www.khanacademy.org/">
                        Online Learning Materials
                    </a>
                </li>

                <li>
                    <a href="https://www.youtube.com/">
                        Educational Videos
                    </a>
                </li>
            </ul>

        </section>

        <hr>

        <!-- Multimedia Section -->
        <section id="media">

            <h2>Learning Through Media</h2>

            <h3>Learning Video</h3>

            <video width="300" controls>
                <source src="educationalvideo.mp4.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>

            <h3>Learning Audio</h3>

            <audio controls>
                <source src="audio.mp3" type="audio/mpeg">
                Your browser does not support the audio tag.
            </audio>

            <figure>

                <img src="studentreading.jpg.jpg"
                     alt="Student reading books"
                     width="300">

                <figcaption>
                    Students improving their knowledge through reading.
                </figcaption>

            </figure>

        </section>

        <hr>

        <!-- Helpful Advice Section -->
        <aside>

            <h2>Helpful Learning Advice</h2>

            <p>
                Make a daily study plan, stay focused and practise
                what you learn to achieve better results.
            </p>

        </aside>

    </main>

    <hr>

    <!-- Footer Section -->
    <footer id="about">

        <h3>About Our Platform</h3>

        <p>
            Online Learning Hub - Making education easy and
            accessible for everyone.
        </p>

        <p>Copyright 2026. All Rights Reserved.</p>

    </footer>

</body>

</html>
