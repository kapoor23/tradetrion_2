<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['Name'];
    $phone = $_POST['Phone'];
    $email = $_POST['Email'];
    $city = $_POST['City'];

    $to = "jayant.thakur.digital@gmail.com";
    $subject = "New Inquiry from Website";
    $message = "Name: $name\nPhone: $phone\nEmail: $email\nCity: $city";
    $headers = "From: $email";

    if (mail($to, $subject, $message, $headers)) {
        echo "Email sent successfully";
    } else {
        echo "Failed to send email";
    }
}
?>