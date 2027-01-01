<?php
session_start();

include 'db_connect.php';

$cart_ids = isset($_SESSION['cart']) ? array_map('intval', array_keys($_SESSION['cart'])) : [];

$status = $_POST['availability'] ?? '';
// $menu_category = isset($_POST['menu_categories']) ? htmlspecialchars($_POST['menu_categories']) : '';
$menu_category = $_POST['menu_categories'] ?? '';

$selected = (isset($_POST['allergens']) && is_array($_POST['allergens'])) ? $_POST['allergens'] : [];

$opening_part = "SELECT i.id, i.name, i.description, i.price, i.image_path, i.is_available, 
                        c.name AS category,
                        GROUP_CONCAT(a.name ORDER BY a.name SEPARATOR ', ') AS allergens
                FROM menu_items i
                JOIN menu_categories c ON c.id = i.category_id
                LEFT JOIN menu_item_allergens mia ON mia.menu_item_id = i.id
                LEFT JOIN allergens a ON a.id = mia.allergen_id";

$status_clause = "";
$category_clause = "";
$allergen_clause = "";
$extra = " WHERE";

$types = "";
$params = [];

if($status !== ''){
    $status_clause = "$extra i.is_available=?";
    $types .= "i";
    $params[] = (int)$status;
    $extra = " AND";
}

if($menu_category){
    $category_clause = "$extra c.name=?";
    $types .= "s";
    $params[] = $menu_category;
    $extra = " AND";
}

foreach($selected as $name) {
    
    $allergen_clause .= "$extra NOT EXISTS (
                            SELECT 1
                            FROM menu_item_allergens m2
                            JOIN allergens a2 ON a2.id = m2.allergen_id
                            WHERE m2.menu_item_id = i.id AND a2.name=?)";
    $types .= "s";
    $params[] = $name;
    $extra = " AND";
}


$group_clause = " GROUP BY i.id";

$sql_statement = "$opening_part $status_clause$category_clause$allergen_clause$group_clause";

$stmt = $conn->prepare($sql_statement);

if($params){
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();


// $result = $conn->query($sql_statement);


$num_results = mysqli_num_rows($result);

// if($num_results > 1){
//     echo "You found " . mysqli_num_rows($result) . " options<br>";
// }else{
//     echo "<br>";
// }

while($row = mysqli_fetch_array($result)){
    $available = $row['is_available'];
    $statusBadge = $available
            ? "<span class='badge text-bg-success'>Available</span>"
            : "<span class='badge text-bg-secondary'>Unavailable</span>";
    $allergenBadges = $row['allergens'] ? htmlspecialchars($row['allergens']) : "No allergens";
    $in_cart = in_array((int)$row['id'], $cart_ids, true);
    echo "<div class='col'>";
        echo "  <div class='card h-100 shadow-sm" . ($available ? "" : " opacity-50") . ($in_cart ? " in-cart" : "") . "' data-id='" . (int)$row['id'] . "'>";
        if ($row['image_path']) {
            echo "<img src='" . htmlspecialchars($row['image_path']) . "' class='card-img-top' alt='" . htmlspecialchars($row['name']) . "' style='height:200px; object-fit:contain;' onerror='this.remove()'>";
        }
        echo "    <div class='card-body'>";
        echo "      <div class='d-flex justify-content-between align-items-start'>";
        echo "        <h5 class='card-title'>" . htmlspecialchars($row['name']) . "</h5>";
        echo "        <span class='fw-bold'>€" . number_format($row['price'], 2) . "</span>";
        echo "      </div>";
        echo "      <p class='card-text'>" . htmlspecialchars($row['description']) . "</p>";
        echo "    </div>";
        echo "    <div class='card-footer bg-transparent border-0 pb-3'>";
        echo "      <div class='mb-2'>" . $allergenBadges . "</div>";
        echo        $statusBadge;
        echo "    </div>";
       $id = (int)$row['id'];
       if ($in_cart){
            $quantity = (int)$_SESSION['cart'][$id]['quantity'];
            echo "<div class='card-qty'>
                    <button type='button' class='plusminus' aria-label='Remove one' onclick='changeCartValue($id, -1, false)'>-</button>
                    <span class='quantity-display'>$quantity</span>
                    <button type='button' class='plusminus' aria-label='Add one' onclick='changeCartValue($id,1,false)'" . ($available ? "" : " disabled") . ">+</button>
                </div>";
       }else{
        echo "<button type='button' class='btn-cart' onclick='addtoCart($id)'" . ($available ? "" : " disabled") . ">Add to Cart</button>";
       }
        echo "  </div>";
        echo "</div>";
    }
   

    $stmt->close();
    $conn->close();
?>
