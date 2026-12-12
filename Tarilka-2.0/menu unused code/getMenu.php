<?php
include 'db_connect.php';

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
    echo "<p class='text-center my-4'>No dishes match your filters...</p>";
} else {
    $current = "";
    while ($row = $result->fetch_assoc()) {

        // new category: close the previous row, open a heading and a new row
        if ($row['category'] !== $current) {
            if ($current !== "") echo "</div>";
            $current = $row['category'];
            echo "<h2 class='mt-5 mb-3'>" . htmlspecialchars($current) . "</h2>";
            echo "<div class='row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4'>";
        }

        $available = $row['is_available'];
        $statusBadge = $available
            ? "<span class='badge text-bg-success'>Available</span>"
            : "<span class='badge text-bg-secondary'>Unavailable</span>";

        // one badge per allergen
        $allergenBadges = "";
        if ($row['allergens']) {
            foreach (explode(',', $row['allergens']) as $a) {
                $allergenBadges .= "<span class='badge text-bg-warning me-1'>"
                                 . htmlspecialchars(ucfirst($a)) . "</span>";
            }
        } else {
            $allergenBadges = "<span class='badge text-bg-light border'>No allergens</span>";
        }

        echo "<div class='col'>";
        echo "  <div class='card h-100 shadow-sm" . ($available ? "" : " opacity-50") . "'>";
        if ($row['image_path']) {
            echo "<img src='" . htmlspecialchars($row['image_path']) . "' class='card-img-top' alt='" . htmlspecialchars($row['name']) . "' style='height:200px; object-fit:cover;' onerror='this.remove()'>";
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
        echo "  </div>";
        echo "</div>";
    }
    echo "</div>"; // close the last category row
}
$stmt->close();
$conn->close();