<?php
$pageTitle = "Admissions";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admissions | Toria 22</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-banner {
    background: #3a3a3a;
    color: #d4af37;
    text-align: center;
    padding: 60px 20px;
}
.page-banner h1 {
    font-size: 36px;
}
.admission-section {
    max-width: 900px;
    margin: 60px auto;
    padding: 0 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    justify-content: center;
}
.admission-info, .admission-form {
    flex: 1;
    min-width: 280px;
}
.admission-info h2, .admission-form h2 {
    color: #3a3a3a;
    border-left: 4px solid #b22222;
    padding-left: 12px;
    margin-bottom: 15px;
}
.admission-info ol {
    padding-left: 20px;
    color: #444;
}
.admission-info li {
    margin-bottom: 8px;
}
.admission-form input,
.admission-form select,
.admission-form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-family: inherit;
}
.admission-form button {
    background: #d4af37;
    color: #3a3a3a;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.admission-form button:hover {
    background: #b22222;
    color: #fff;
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
                <li><a href="academics.php">Courses</a></li>
                <li><a href="admissions.php" class="active">Admissions</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>
    <section class="page-banner">
    <h1>Admissions</h1>
</section>
    <section class="admission-section">
    <div class="admission-info">
        <h2>How to Apply</h2>
        <p>Ready to start your coding journey? Fill out the form to apply. No prior
        experience needed — we'll help you find the right course to start with.</p>
        <ol>
            <li>Fill out the application form</li>
            <li>We'll reach out to discuss your goals</li>
            <li>Get started with your first class</li>
        </ol>
    </div>

    <div class="admission-form">
        <h2>Apply Now</h2>
        <form action="admissions-process.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="tel" name="phone" placeholder="Phone Number">
            <select name="course" required>
                <option value="">Select a Course</option>
                <option value="Web Development">Web Development</option>
                <option value="Python Programming">Python Programming</option>
                <option value="Beginner Coding">Beginner Coding</option>
            </select>
            <textarea name="message" rows="4" placeholder="Anything else you'd like us to know?"></textarea>
            <button type="submit">Submit Application</button>
        </form>
    </div>
</section>

</body>
</html>