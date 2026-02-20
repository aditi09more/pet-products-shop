<?php

include 'config.php';

<?php
// stocks.php

// Include database connection file
include 'shop_db.php';

// Function to get and display product stocks
function getProductStocks() {
    global $conn;

    // Query to get product stocks
    $sql = "SELECT id, name, pet_type, size, price, stocks FROM products";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Check if there are any stocks
        if (mysqli_num_rows($result) > 0) {
            echo "<h2>Product Stocks</h2>";
            echo "<table>";
            echo "<tr><th>Product ID</th><th>Name</th><th>Pet Type</th><th>Size</th><th>Price</th><th>Stocks</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['pet_type'] . "</td>";
                echo "<td>" . $row['size'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td>" . $row['stocks'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "No product stocks available.";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Display product stocks
getProductStocks();

// Close the database connection
mysqli_close($conn);
?>
