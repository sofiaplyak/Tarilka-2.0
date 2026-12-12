<?php
session_start();
include 'db_connect.php';

$conn = new mysqli("sofiiaproject", "root", "", "tarilka_db");

$categories = $conn->query("SELECT id, name FROM menu_categories ORDER BY sort_order");

// read the allowed allergen values from the SET column definition
$col = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'allergens'")->fetch_assoc();
preg_match_all("/'([^']+)'/", $col['Type'], $m);
$allergens = $m[1];

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tarilka Menu</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <center><h1>Our Menu</h1></center>

    <form id="menu_form" onsubmit="return false;">
        <select id="category" onchange="updateMenu()">
            <option value="">All categories</option>
            <?php while ($c = $categories->fetch_assoc()): ?>
                <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <select id="availability" onchange="updateMenu()">
            <option value="">Any availability</option>
            <option value="1">Available</option>
            <option value="0">Unavailable</option>
        </select>

        <div id="allergens">
            <b>Exclude allergens:</b>
            <?php foreach ($allergens as $a): ?>
                <label>
                    <input type="checkbox" name="allergens" value="<?= htmlspecialchars($a) ?>" onclick="updateMenu()">
                    <?= htmlspecialchars(ucfirst($a)) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </form>

    <div id="menu_response"></div>

    <script src="js/menu.js"></script>
</body>
</html>