<?php
session_start();
include 'cartFunctions.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

include '../db_connect.php';

// Prepare the SQL statement
$sql_statement = "SELECT id, name, price, image_path
                  FROM menu_items
                  WHERE id = ? AND is_available = 1";

// Prepare and execute the statement
$stmt = $conn->prepare($sql_statement);
$stmt->bind_param("i", $id);  // 'i' indicates that $id is an integer
$stmt->execute();
$result = $stmt->get_result();

// Initialize cart info
$no_of_items = 0;
$total_price = 0;

if ($row = $result->fetch_assoc()) {  // Fetch the single row directly

    PHPaddToCart(
        $row['id'],
        $row['price'],
        $row['name'],
        $row['image_path']
    );

}

// Always work out the current totals (also when the item was not found)
$return_info = countItemsAndPrice();
$no_of_items = $return_info['no_of_items'];
$total_price = $return_info['total_price'];

$stmt->close();
$conn->close();

  $total_price = number_format($total_price, 2);

// Display cart info
echo "<a href=\"#\" onclick='showShoppingBasket()'><img src=\"../img/cart.png\" width=\"40\"></a>";
echo "<span style='display:inline-block; margin-left:10px;'>";
echo "<span style='background-color: #0f3680; color: #f9d12b; padding: 2px 6px; border-radius: 4px;'>";
echo $no_of_items;
echo "</span>";
echo "<br>";
echo "€" . $total_price;
echo "</span>";
?>
