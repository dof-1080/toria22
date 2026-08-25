<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $course = htmlspecialchars($_POST['course']);
    $message = htmlspecialchars($_POST['message']);

    $to = "daoduolufunmilayo042@gmail.com";
    $subject = "New Admission Application from $name";
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nCourse: $course\n\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Thank you for applying! We'll be in touch soon.";
    } else {
        echo "Something went wrong. Please try again later.";
    }
} else {
    header("Location: admissions.php");
    exit();
}
?>