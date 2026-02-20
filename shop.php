<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
    exit(); // Ensure script stops execution after redirect
}

if (isset($_POST['add_to_cart'])) {

    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    // Fetch product details from the database to get stock and discount
    $fetch_product_details = mysqli_query($conn, "SELECT * FROM `products` WHERE name = '$product_name'") or die('Query failed: ' . mysqli_error($conn));
    $product_details = mysqli_fetch_assoc($fetch_product_details);

    $stock = $product_details['stock'];
    $discount = $product_details['discount'];

    // Check if the product is already in the user's cart
    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('Query failed: ' . mysqli_error($conn));

    if (mysqli_num_rows($check_cart_numbers) > 0) {
        $message[] = 'This pet product is already in your cart!';
    } else {
        // Check if the requested quantity is available in stock
        if ($product_quantity > $stock) {
            $message[] = 'Sorry, the requested quantity is not available in stock.';
        } else {
            // Calculate discounted price
            $discounted_price = $product_price - ($product_price * ($discount / 100));

            // Insert the product into the user's cart
            $insert_query = "INSERT INTO `cart` (user_id, name, price, quantity, image, discounted_price) VALUES ('$user_id', '$product_name', '$discounted_price', '$product_quantity', '$product_image', '$discounted_price')";
            mysqli_query($conn, $insert_query) or die('Query failed: ' . mysqli_error($conn));
            $message[] = 'Pet product added to cart!';
        }
    }
}

// Fetch the cart items to calculate the total price with discounts
$fetch_cart_items = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('Query failed: ' . mysqli_error($conn));

$total_price = 0;

while ($cart_item = mysqli_fetch_assoc($fetch_cart_items)) {
    // Use the discounted_price if available, otherwise use the original price
    $item_price = isset($cart_item['discounted_price']) ? $cart_item['discounted_price'] : $cart_item['price'];
    $total_price += ($item_price * $cart_item['quantity']);
}

?>

<!-- Rest of your HTML code remains unchanged -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Supply Shop</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <?php include 'header.php'; ?>

    <div class="heading">
        <h3>Our Pet Supply Shop</h3>
        <p> <a href="home.php">Home</a> / Pet Shop </p>
    </div>

    <section class="products">

        <h1 class="title">Latest Pet Products</h1>

        <div class="box-container">

            <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
            ?>
                    <form action="" method="post" class="box">
                        <img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
                        <div class="name"><?php echo $fetch_products['name']; ?></div>
                        <div class="price">₹<?php echo isset($fetch_products['discounted_price']) ? $fetch_products['discounted_price'] : $fetch_products['price']; ?>/-</div>
                        <div class="category">Category: 
                            <?php
                            switch ($fetch_products['category_id']) {
                                case 1:
                                    echo 'Food';
                                    break;
                                case 2:
                                    echo 'Grooming';
                                    break;
                                case 3:
                                    echo 'Toys';
                                    break;
                                default:
                                    echo 'Unknown Category';
                            }
                            ?>
                        </div>
                        <div class="stock">Stock: <?php echo $fetch_products['stock']; ?></div>
                        <div class="discount">Discount: <?php echo $fetch_products['discount']; ?>%</div>
                        <input type="number" min="1" name="product_quantity" value="1" class="qty">
                        <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
                        <input type="hidden" name="product_price" value="<?php echo isset($fetch_products['discounted_price']) ? $fetch_products['discounted_price'] : $fetch_products['price']; ?>">
                        <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
                        <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
                    </form>
            <?php
                }
            } else {
                echo '<p class="empty">No pet products added yet!</p>';
            }
            ?>
        </div>

    </section>

    <?php include 'footer.php'; ?>

    <!-- custom js file link  -->
    <script src="js/script.js"></script>

</body>

</html>
