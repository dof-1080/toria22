<?php
$pageTitle = "Courses";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses | Toria 22</title>
    <link rel="stylesheet" href="style.css
    ">
    <style>
        .course-details {
    max-width: 900px;
    margin: 60px auto;
    padding: 0 20px;
}
.course-block {
    margin-bottom: 40px;
    padding-left: 15px;
    border-left: 4px solid #b22222;
}
.course-block h2 {
    color: #3a3a3a;
    margin-bottom: 10px;
}
.course-block p {
    color: #444;
    line-height: 1.6;
    margin-bottom: 10px;
}
.course-block ul {
    padding-left: 20px;
    color: #444;
}
.course-block li {
    margin-bottom: 6px;
}
    </style>
</head>
<body>

    <header>
        <div class="logo">TORIA 22</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="academics.php" class="active">Courses</a></li>
                <li><a href="admissions.php">Admissions</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="page-banner">
    <h1>Our Courses</h1>
</section>

<section class="course-details">
    <div class="course-block">
        <h2>Web Development</h2>
        <p>Learn to build real websites from scratch using HTML, CSS, JavaScript, and PHP.
        Students progress from static pages to full dynamic, database-driven sites.</p>
        <ul>
            <li>HTML & CSS fundamentals</li>
            <li>JavaScript basics</li>
            <li>PHP & MySQL for full-stack development</li>
            <li>Building real projects (portfolios, websites)</li>
        </ul>
    </div>

    <div class="course-block">
        <h2>Python Programming</h2>
        <p>Master programming logic and problem-solving using Python — one of the most
        beginner-friendly and widely used languages in the industry.</p>
        <ul>
            <li>Variables, loops, and functions</li>
            <li>Working with data structures</li>
            <li>Intro to automation and scripting</li>
        </ul>
    </div>

    <div class="course-block">
        <h2>Beginner Coding</h2>
        <p>No experience needed. This track eases complete beginners into programming concepts
        before moving into a specialized track like Web Development or Python.</p>
        <ul>
            <li>Programming logic basics</li>
            <li>Intro to how the web works</li>
            <li>Choosing your specialization</li>
        </ul>
    </div>
</section>
<footer>
    <p>&copy; <?php echo date("Y"); ?> Toria 22. All rights reserved.</p>
    <p><a href="index.php">Home</a> | <a href="about.php">About</a></p>
</footer>
</body>
</html>