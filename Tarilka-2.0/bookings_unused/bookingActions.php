<?php
// bookingActions.php — keeps the selected dishes in $_SESSION['booking_items']
session_start();
require '../db_connect.php';
if (!isset($conn)) {   // db_connect.php may only define the credentials
    $conn = new mysqli($servername, $username, $password, 'tarilka_db');
}
header('Content-Type: application/json');

if (!isset($_SESSION['booking_items'])) {
    $_SESSION['booking_items'] = [];
}

$action = $_POST['action'] ?? '';
$id     = intval($_POST['item_id'] ?? 0);

if ($action === 'add' && $id > 0) {
    if (isset($_SESSION['booking_items'][$id])) {
        $_SESSION['booking_items'][$id]['qty']++;
    } else {
        $sql = "SELECT id, name, price FROM menu_items WHERE id = $id AND is_available = 1";
        $res = $conn->query($sql);
        if ($row = $res->fetch_assoc()) {
            $_SESSION['booking_items'][$id] = [
                'name'  => $row['name'],
                'price' => (float)$row['price'],
                'qty'   => 1
            ];
        } else {
            echo json_encode(['ok' => false, 'error' => 'Dish not found or unavailable']);
            exit;
        }
    }
} elseif ($action === 'setQty' && isset($_SESSION['booking_items'][$id])) {
    $qty = intval($_POST['qty'] ?? 1);
    if ($qty < 1) {
        unset($_SESSION['booking_items'][$id]);
    } else {
        $_SESSION['booking_items'][$id]['qty'] = min($qty, 99);
    }
} elseif ($action === 'remove') {
    unset($_SESSION['booking_items'][$id]);
} elseif ($action === 'clear') {
    $_SESSION['booking_items'] = [];
}

$count = 0; $total = 0;
foreach ($_SESSION['booking_items'] as $it) {
    $count += $it['qty'];
    $total += $it['qty'] * $it['price'];
}
echo json_encode(['ok' => true, 'count' => $count, 'total' => $total]);
