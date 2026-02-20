<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Add this style to your existing stylesheet or create a new one */
      .horizontal-box-container {
         display: flex;
         justify-content: space-between; 
      }

      .horizontal-box {
         text-align: center;
         max-width: 200px; /* Adjust the maximum width as needed */
         margin: 0 10px; /* Adjust the margin as needed */
      }

      .horizontal-box img {
         max-width: 100%;
         height: auto;
      }
   </style>

</head>

<body>

   <?php include 'header.php'; ?>

   <div class="heading">
      <h3>About Us</h3>
      <p><a href="home.php">Home</a> / About</p>
   </div>

   <section class="about">

      <div class="flex">

         <div class="image">
            <a href="shop.php"> <!-- Add this anchor tag -->
               <img src="images/petRC.png" alt="">
            </a>
         </div>

         <div class="content">
            <h3>Recommendation</h3>
            <p>shop products from pet paws</p>
            <p>In our shop, you can search pet accessories, pet food,and some toys most importantly it is necessary for our pet to stay healthy by eating good healthy food products. shop now for your pet from pet paws</p>
            <a href="shop.php" class="btn">Shop Now</a>
         </div>

      </div>

   </section>

   

      </div>

   </section>

   <?php include 'footer.php'; ?>

   <!-- Custom JS file link -->
   <script src="js/script.js"></script>

</body>

</html>
