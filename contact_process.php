<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email   = htmlspecialchars(strip_tags(trim($_POST['email'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    if (empty($name) || empty($email) || empty($message)) {
        echo "<p class='error'>All fields are required.</p>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p class='error'>Please enter a valid email address.</p>";

    } elseif (strlen($message) < 10) {
        echo "<p class='error'>Message must be at least 10 characters.</p>";

    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "<p class='success'>Thank you " . $name . "! Your message was sent successfully.</p>";
        } else {
            echo "<p class='error'>Something went wrong. Please try again.</p>";
        }

        $stmt->close();
    }

} else {
    echo "<p class='error'>Invalid request.</p>";
}

?>