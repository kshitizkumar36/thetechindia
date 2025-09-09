<!DOCTYPE html>
<html>
<head>
    <title>Send Password Reset Email</title>
</head>
<body>
    <form method="POST" action="">
        <button type="submit" name="send_email">Send Password Reset Email</button>
    </form>
    <?php
    if (isset($_POST['send_email'])) {
        // Recipient email
        $to = "kshitiz.ranchi@gmail.com";
        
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
            <h2>Welcome Dear''</h2>
            <h3>You are creator of The Tech India Blogging community!! </h3>
            <div style='background-color:yellow; width:100px; padding:8px; border-radius:10px;'>
                <h4>Your Login Credentials are:</h4> <br>
                <h3>
                Login ID= Mail ID <br>
                Password = Password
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
        if (@mail($to, $subject, $message, $headers)) {
            echo "<p style='color: green;'>Password Reset Email Sent Successfully!</p>";
        } else {
            echo "<p style='color: red;'>Failed to send email. Please check your mail server configuration.</p>";
        }
    }
    ?>
</body>
</html>
