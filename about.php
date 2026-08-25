<?php
$pageTitle = "About";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Toria 22</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* paste all your CSS from index.php here — navbar, hero, etc. */
    </style>
</head>
<body>

    <header>
        <div class="logo">TORIA 22</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="academics.php">Courses</a></li>
                <li><a href="admissions.php">Admissions</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

     <section class="page-banner">
    <h1>About Toria 22</h1>
</section>
<section class="about-content">
    <h2>Our Story</h2>
    <p>Toria 22 started with a simple idea: coding shouldn't feel intimidating. We built a place
    where beginners can learn to write real code, build real projects, and grow into confident
    developers — no prior experience required. Replace this with your own school's actual story.</p>

    <h2>Our Mission</h2>
    <p>To make quality coding education accessible to anyone willing to learn, through hands-on
    teaching and real-world projects. Replace this with your own mission statement.</p>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Toria 22. All rights reserved.</p>
    <p><a href="contact.php">Contact Us</a> | <a href="index.php">Home</a></p>
</footer>

</body>
</html>