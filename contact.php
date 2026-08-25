<?php
$pageTitle = "Contact";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Toria 22</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #222; }

       
        /* PAGE BANNER */
        .page-banner {
            background: #3a3a3a;
            color: #d4af37;
            text-align: center;
            padding: 60px 20px;
        }
        .page-banner h1 { font-size: 36px; }

        /* CONTACT SECTION */
        .contact-section {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
        }
        .contact-info, .contact-form {
            flex: 1;
            min-width: 280px;
        }
        .contact-info h2, .contact-form h2 {
            color: #3a3a3a;
            border-left: 4px solid #b22222;
            padding-left: 12px;
            margin-bottom: 15px;
        }
        .contact-info p { margin-bottom: 12px; color: #444; line-height: 1.6; }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-family: inherit;
        }
        .contact-form button {
            background: #d4af37;
            color: #3a3a3a;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .contact-form button:hover { background: #b22222; color: #fff; }

     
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
                <li><a href="admissions.php">Admissions</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="page-banner">
        <h1>Contact Us</h1>
    </section>

    <section class="contact-section">
        <div class="contact-info">
            <h2>Get In Touch</h2>
            <p>Have questions about our courses or admissions? Reach out — we'd love to hear from you.</p>
            <p><strong>Email:</strong> info@tecshores.com</p>
            <p><strong>Phone:</strong> +234 905 797 1044</p>
            <p><strong>Address:</strong> Your school address here</p>
        </div>

        <div class="contact-form">
            <h2>Send a Message</h2>
            <form action="contact-process.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Toria 22. All rights reserved.</p>
        <p><a href="index.php">Home</a> | <a href="about.php">About</a></p>
    </footer>

</body>
</html>