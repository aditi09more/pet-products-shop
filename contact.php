<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
}

if (isset($_POST['send'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = $_POST['number'];
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $errors = array();

    // Validate name
    if (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $errors[] = 'Please enter a valid name with only alphabets and spaces.';
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@') || !strpos($email, '.com')) {
        $errors[] = 'Please enter a valid email address containing both "@" and ".com".';
    }

    // Validate number format
    if (!preg_match('/^\+91[0-9]{10}$/', $number)) {
        $errors[] = 'Please enter a valid phone number in the format +91xxxxxxxxxx.';
    }

    // Check if there are any errors
    if (empty($errors)) {
        $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

        if (mysqli_num_rows($select_message) > 0) {
            $message[] = 'Message sent already!';
        } else {
            mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
            $message[] = 'Message sent successfully!';
        }
    } else {
        // Display errors
        foreach ($errors as $error) {
            $message[] = $error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="heading">
        <h3>Contact us</h3>
        <p> <a href="home.php">Home</a> / Contact </p>
    </div>

    <section class="contact">

        <form action="" method="post">
            <h3>Say something!</h3>
            <input type="text" name="name" required pattern="[A-Za-z ]+" title="Only alphabets and spaces are allowed" placeholder="Enter your name" autocomplete="off" class="box">
            <input type="email" name="email" required title="Please enter a valid email address containing both '@' and '.com'" placeholder="Enter your email" autocomplete="off" class="box">
            <input type="tel" name="number" required pattern="\+91[0-9]{10}" title="Must start with +91 and followed by 10 digits" placeholder="Enter your number" autocomplete="off" class="box">
            <textarea name="message" class="box" placeholder="Enter your message" id="" cols="30" rows="10"></textarea>
            <input type="submit" value="Send message" name="send" class="btn">
        </form>

    </section>

    <?php include 'footer.php'; ?>

    <!-- Custom JS file link -->
    <script src="js/script.js"></script>

</body>

</html>
