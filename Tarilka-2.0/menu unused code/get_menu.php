<?php
$conn = new mysqli("sofiiaproject", "root", "", "tarilka_db");

$category     = $_GET['category'] ?? '';
$availability = $_GET['availability'] ?? '';
$exclude      = !empty($_GET['exclude']) ? explode(',', $_GET['exclude']) : [];

$sql = "SELECT i.name, i.description, i.price, i.image_path, i.allergens, i.is_available,
               c.name AS category
        FROM menu_items i
        JOIN menu_categories c ON c.id = i.category_id
        WHERE 1=1";
$types = "";
$params = [];

if ($category !== '') {
    $sql .= " AND i.category_id = ?";
    $types .= "i";
    $params[] = (int)$category;
}
if ($availability !== '') {
    $sql .= " AND i.is_available = ?";
    $types .= "i";
    $params[] = (int)$availability;
}
// NULL allergens means "no allergens", so COALESCE keeps those dishes
foreach ($exclude as $a) {
    $sql .= " AND FIND_IN_SET(?, COALESCE(i.allergens, '')) = 0";
    $types .= "s";
    $params[] = $a;
}
$sql .= " ORDER BY c.sort_order, i.name";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No dishes match your filters.</p>";
} else {
    $current = "";
    while ($row = $result->fetch_assoc()) {
        if ($row['category'] !== $current) {
            $current = $row['category'];
            echo "<h2>" . htmlspecialchars($current) . "</h2>";
        }
        $status = $row['is_available'] ? "Available" : "Unavailable";
        echo "<div class='menu-item'>";
        if ($row['image_path']) {
            echo "<img src='" . htmlspecialchars($row['image_path']) . "' width='120' alt=''>";
        }
        echo "<h3>" . htmlspecialchars($row['name']) . " – €" . number_format($row['price'], 2) . "</h3>";
        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
        echo "<small>Allergens: " . htmlspecialchars($row['allergens'] ?: 'none') . " | " . $status . "</small>";
        echo "</div>";
    }
}
$stmt->close();
$conn->close();