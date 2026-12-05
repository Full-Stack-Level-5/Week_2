<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "The Nervous System",
        "description" => "Neurons have an architecture that consists of a cell body and two sets of additional compartments called ‘processes’. One of these sets are called axons; their job is to transmit information from the neuron on to others to which it is connected. The other set are called dendrites - their job is to receive the information being transmitted by the axons of other neurons. Neurons are organised into complex chains and networks that are the pathways through which information in the nervous system is transmitted.",
        "image" => "images/Nervous%20system.jpg",
        "alt" => "Diagram of the human nervous system",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "The Brain",
        "description" => "The Brain is the most complex part of the human body. This three-pound organ is the seat of intelligence, interpreter of the senses, initiator of body movement, and controller of behavior. For centuries, scientists and philosophers have been fascinated by the brain, but until recently they viewed it as nearly incomprehensible.",
        "image" => "images/brain.jpg",
        "alt" => "Labelled diagram of the human brain",
        "category" => ["Level" => "Advanced", "Length" => "8 weeks"]
    ],
    [
        "title" => "The Heart",
        "description" => "The heart is a fist-sized organ that pumps blood throughout your body. It’s your circulatory system’s main organ. Your heart contains four muscular sections (chambers) that briefly hold blood before moving it. Electrical impulses make your heart beat, moving blood through these chambers.",
        "image" => "images/heart.png",
        "alt" => "Diagram of the inside of the human heart",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="images/logo.png"><link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="style.css">
    <title>Student Learning Platform</title>
</head>
<body>
<section class="main_section">
    <header>
        <nav>
            <div class="company_logo">
                <img src="images/Company%20logo.jpg" >
            </div>
            <div class="nav_list">
                <span><a href="https://google.com"><i class="fa-solid fa-magnifying-glass"></i></a></span>
                <span><i class="fa-solid fa-bell"></i></span>
                <span><i class="fa-solid fa-circle-user"></i></span>
            </div>
        </nav>
    </header>
    <section class="main_body">
        <aside>
            <ul>
                <li>
                    <i class="fa-solid fa-layer-group"></i>
                    <a href="index.php">Dashboard</a>
                </li>
                <li>
                    <i class="fa-solid fa-graduation-cap"></i>
                    <a href="document.html">Documentation</a>
                </li>
                <li>
                    <i class="fa-solid fa-video"></i>
                    <a href="video.html">Videos</a>
                </li>
            </ul>
        </aside>
        <section class="sub_body">
            <section class="dashboard">
                <?php
                $videos=["video1"=> "videos/The%20Nervous%20System%20%20_%20Video%20for%20Kids.mp4",
                "video2"=>"videos/GCSE%20Biology%20-%20The%20Brain.mp4 ",
                "video3"=>"videos/28%20Exams).mp4"];
                ?>
                <section class="vid">
                    <h2>Videos</h2>
                    <?php foreach ($videos as $resource): ?>
                    <video src="<?= $resource?>" Controls></video>
                        <?php endforeach; ?>
                </section>
                <section class="doc">
                    <h2>Documentation</h2>
                    <?php foreach ($featuredCourses as $course): ?>
                        <article>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                        </article>
                    <?php endforeach; ?>

                    <h2>Beginner Courses</h2>
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                        </article>
                    <?php endforeach; ?>

                    <h2>Course at a glance</h2>
                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
                </section>
            </section>
        </section>
    </section>
</section>
</body>
</html>
