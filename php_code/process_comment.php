<?php
// Database connection
include'../includes/connect.php';

// Check connection
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $website = htmlspecialchars($_POST['website']);
    $comment = htmlspecialchars($_POST['comment']);
    $post_id= $_POST['post_id'];

    // SQL query to insert data
    $sql = "INSERT INTO comments (name, email, post_id, comment) VALUES ('$name', '$email', '$post_id', '$comment')";

    if ($connect->query($sql) === TRUE) {
        echo "Comment posted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $connect->error;
    }
}

$connect->close();
?>
