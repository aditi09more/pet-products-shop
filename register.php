<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
    $user_type = $_POST['user_type'];

    // Validate name (alphabets and space only)
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $message[] = 'Invalid name format! Only alphabets and space are allowed.';
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message[] = 'Invalid email format!';
    } else {
        // Additional email validation (contains @ and .com)
        if (!strpos($email, '@') || !strpos($email, '.com')) {
            $message[] = 'Email must contain @ and .com!';
        }

        if ($user_type === 'user') {
            // Process user registration
            mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES('$name', '$email', '$cpass', '$user_type')") or die('query failed');
            $message[] = 'User registered successfully!';
            header('location: login.php'); // Redirect to login page
        } else if ($user_type === 'admin') {
            // Check if admin already exists
            $adminExistsQuery = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'");
            if (mysqli_num_rows($adminExistsQuery) > 0) {
                $message[] = 'An admin account already exists. Only one admin is allowed.';
            } else {
                // Check if the secret code is correct
                $secretCode = mysqli_real_escape_string($conn, $_POST['admin123']);
                if ($secretCode === 'admin123') {
                    // Process admin registration
                    mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES('$name', '$email', '$cpass', '$user_type')") or die('query failed');
                    $message[] = 'Admin registered successfully!';
                    header('location: login.php'); // Redirect to login page
                } else {
                    $message[] = 'Incorrect secret code. Admin registration failed.';
                }
            }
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
   <title>Register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <?php
   if (isset($message)) {
      foreach ($message as $msg) {
         echo '
         <div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
   ?>
   
   <div class="form-container">
      <form action="" method="post">
         <h3>Register Now</h3>
         <input type="text" name="name" placeholder="Enter your name" pattern="[a-zA-Z ]+" title="Only alphabets and space are allowed" autocomplete="off" required class="box">
         <input type="email" name="email" placeholder="Enter your email (e.g., user@example.com)" title="Email must contain @ and .com" autocomplete="off" required class="box">
         <input type="password" name="password" placeholder="Enter your password" required class="box">
         <input type="password" name="cpassword" placeholder="Confirm your password" required class="box">
         <select name="user_type" class="box" onchange="toggleSecretCode(this)">
            <option value="user">User</option>
            <option value="admin">Admin</option>
         </select>
         <div id="secretCodeField" style="display: none;">
             <input type="password" name="admin123" placeholder="Enter secret code" class="box">
         </div>
         <input type="submit" name="submit" value="Register Now" class="btn">
         <p>Already have an account? <a href="login.php">Login Now</a></p>
      </form>
   </div>
   
   <script>
       function toggleSecretCode(selectElement) {
           var secretCodeField = document.getElementById('secretCodeField');
           if (selectElement.value === 'admin') {
               secretCodeField.style.display = 'block';
           } else {
               secretCodeField.style.display = 'none';
           }
       }
   </script>
</body>
</html>
