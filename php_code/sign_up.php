<?php
// Start output buffering
ob_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer library
require 'vendor/autoload.php'; // Adjust the path if necessary

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include'../includes/connect.php';
$mysqli= $connect;

// Create MySQLi connection
$mysqli = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    echo json_encode(["status" => "fail", "message" => "Database connection failed: " . $mysqli->connect_error]);
    exit();
}

// Get POST data from AJAX
$name = $mysqli->real_escape_string($_POST['name']);
$email = $mysqli->real_escape_string($_POST['email']);
$password = $_POST['password']; // Get the raw password
$otp = rand(100000, 999999); // Generate OTP if needed
$username = $name; // Use name as username
$country = ''; // Replace with actual country data from the form if applicable
$state = ''; // Replace with actual state data from the form if applicable
$city = ''; // Replace with actual city data from the form if applicable
$status = 0; // Assuming 1 means active
$created_at = date("Y-m-d H:i:s");

// Check if the email already exists
$emailCheckSql = "SELECT COUNT(*) FROM `user` WHERE `email` = ?";
$emailCheckStmt = $mysqli->prepare($emailCheckSql);
$emailCheckStmt->bind_param("s", $email);
$emailCheckStmt->execute();
$emailCheckStmt->bind_result($emailCount);
$emailCheckStmt->fetch();
$emailCheckStmt->close();

if ($emailCount > 0) {
    echo json_encode(["status" => "fail", "message" => "You are already our member."]);
    $mysqli->close();
    exit();
}

// Prepare the SQL statement to insert new user
$sql = "INSERT INTO `user` (`otp`, `password`, `username`, `country`, `state`, `city`, `email`, `status`, `created_at`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if ($stmt) {
    // Hash the password before storing it
    // $hashedPassword = password_hash($password, PASSWORD_DEFAULT); 
      $hashedPassword = $password; 

    // Bind parameters
    $stmt->bind_param("issssssis", $otp, $hashedPassword, $username, $country, $state, $city, $email, $status, $created_at);

    // Execute the statement
    if ($stmt->execute()) 
    {

        // mail area

         $to = $email;
        
        // Email subject
        $subject = "Welcome to The Tech India";
        
        // Email content
        $message = "
        <html>
        <head>
            <title>Welcome to The Tech India</title>
            <style>
            .image-link {
    display: inline-block;  /* Ensures the anchor is treated as a block-level element */
    width: 100%;  /* Set the container (anchor) to take full width of its parent */
    max-width: 100%;  /* Prevents the image from overflowing the container */
}

.responsive-img {
    width: 100%;  /* Ensures the image takes up the full width of the parent container */
    height: auto;  /* Maintains the aspect ratio */
    object-fit: contain;  /* Ensures the image is contained within the parent without stretching or overflowing */
}

</style>

        </head>
        <body >
        <center style='background-color:#eaf1fb; border-radius:20px;background-color: lightblue; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5);'>
            <img src='https://thetechindia.in/assets/imgs/logo/mylogo.png'>
            <h2>Welcome Dear '".$name."'</h2>
            <h3>You are creator of The Tech India Blogging community!! </h3>
            <div style='background-color:yellow; width:300px; padding:8px; border-radius:10px;'>
                <h4>Your Login Credentials are:</h4> <br>
                <h3>
                Login ID= ".$email." <br>
                Password = ".$password."
                </h3>

            </div>
            <a href='https://thetechindia.in' class='image-link'>
    <img class='responsive-img' src='https://thetechindia.in/india.png' alt='India'>
</a>

            <p>If you did not request this, please ignore this email.</p>
            </center>
        </body>
        </html>
        ";

        // Email headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: kshitiz@thetechindia.in" . "\r\n";
        
        // Send email and handle errors
        if (@mail($to, $subject, $message, $headers)) 
        {
            // one mail send to kshitiz
              $to1= 'kshitiz.ranchi@gmail.com';
             $subject1 = "New User Registered on The Tech India!";
             $message1 = "
        <html>
        <head>
            <title>Welcome to The Tech India</title>
            <style>
            .image-link {
    display: inline-block;  /* Ensures the anchor is treated as a block-level element */
    width: 100%;  /* Set the container (anchor) to take full width of its parent */
    max-width: 100%;  /* Prevents the image from overflowing the container */
}

.responsive-img {
    width: 100%;  /* Ensures the image takes up the full width of the parent container */
    height: auto;  /* Maintains the aspect ratio */
    object-fit: contain;  /* Ensures the image is contained within the parent without stretching or overflowing */
}

</style>

        </head>
        <body >
        <center style='background-color:#eaf1fb; border-radius:20px;background-color: lightblue; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5);'>
            <img src='https://thetechindia.in/assets/imgs/logo/mylogo.png'>
            <h2>Baba ji ki Jai ho!!!
            new Bakra fsa  , His name is- '".$name."'</h2>
            <h3>Ptao isko v ab!! </h3>
            <div style='background-color:yellow; width:300px; padding:8px; border-radius:10px;'>
                <h4>Uska  Login Credentials :</h4> <br>
                <h3>
                Login ID= ".$email." <br>
                Password = ".$password."
                </h3>

            </div>
            <a href='https://thetechindia.in' class='image-link'>
   Login
</a>

            <p>If you did not request this, please ignore this email.</p>
            </center>
        </body>
        </html>
        ";

            if (@mail($to1, $subject1, $message1, $headers))
            {

            //end of mail sending to kshitiz
        // end of mail area
       
        echo json_encode(["status" => "success", "message" => "User registration successful. A welcome email has been sent."]);
        }
        else
        {
            echo json_encode(["status" => "success", "message" => "User registration successful."]);
        }
    }
    } 
    else 
    {
        echo json_encode(["status" => "fail", "message" => "User registration failed: " . $stmt->error]);
    }

    // Close the statement
    $stmt->close();
} else {
    echo json_encode(["status" => "fail", "message" => "Statement preparation failed: " . $mysqli->error]);
}

// Close the database connection
$mysqli->close();

// End output buffering and flush output
ob_end_flush();
?>
