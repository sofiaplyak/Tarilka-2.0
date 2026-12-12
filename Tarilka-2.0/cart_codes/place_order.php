<?php

$formatted_html = "";

session_start();

$user_id = $_SESSION["user_id"] ?? 0;
$total_price = 0;

include '../db_connect.php';

// Booking details are posted from the form on booking.php
$full_name   = trim($_POST['full_name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$phone       = trim($_POST['phone'] ?? '');
$event_date  = trim($_POST['event_date'] ?? '');
$guest_count = (int)($_POST['guest_count'] ?? 0);
$service_id  = !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null;
$venue       = trim($_POST['venue'] ?? '');
$notes       = trim($_POST['notes'] ?? '');

// Check the required details are there and valid
$errors = [];
if ($full_name === '') { $errors['full_name'] = "*required"; }
if ($email === '') { $errors['email'] = "*required"; }
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = "*invalid"; }
if ($event_date === '') { $errors['event_date'] = "*required"; }
elseif ($event_date < date('Y-m-d')) { $errors['event_date'] = "*date is in the past"; }
if ($guest_count < 1) { $errors['guest_count'] = "*required"; }

if (!empty($errors)) {
    echo json_encode([
        "status" => "invalid",
        "errors" => $errors,
        "html" => $formatted_html,
    ]);
    exit;
}

// Customers can book without an account, so user_id is NULL for guests
$db_user_id = ($user_id != 0) ? $user_id : null;
$phone = ($phone !== '') ? $phone : null;
$venue = ($venue !== '') ? $venue : null;
$notes = ($notes !== '') ? $notes : null;

// Insert the booking into the bookings table
$stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, full_name, email, phone, event_date, guest_count, venue, notes) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("iissssiss", $db_user_id, $service_id, $full_name, $email, $phone, $event_date, $guest_count, $venue, $notes);
// Execute the statement
if ($stmt->execute()) {
    // Retrieve the last inserted booking_id
    $booking_id = $conn->insert_id;
} else {
    $stmt->close();
    echo json_encode(["status" => "error", "html" => "Error: " . $conn->error]);
    exit;
}
$stmt->close();

$formatted_html .= "<br><b>BOOKING REQUEST HAS BEEN MADE</b><br>";

// Add the menu items from the cart (the cart can be empty: a booking without chosen dishes is allowed)
if (!empty($_SESSION['cart'])) {

    $formatted_html .= "<table style=\"width: 90%\">
                        <tr>
                        <th class=\"custom-header-blue\">Item</th>
                        <th class=\"custom-header-blue\">Quantity</th>
                        <th class=\"custom-header-blue\">Price</th>
                        <th class=\"custom-header-blue\">Subtotal</th>
                        </tr>";

    foreach ($_SESSION['cart'] as $cart_item) {

        // Insert the item into the booking_items table
        $stmt = $conn->prepare("INSERT INTO booking_items (booking_id, menu_item_id, quantity) VALUES (?,?,?)");
        $sub_total = $cart_item["quantity"] * $cart_item["price"];
        $stmt->bind_param("iii", $booking_id, $cart_item["id"], $cart_item["quantity"]);
        // Execute the statement
        $stmt->execute();
        $stmt->close();

        $formatted_html .= "<tr><td>" . htmlspecialchars($cart_item['name']) . "</td>";
        $formatted_html .= "<td>" . $cart_item["quantity"] . "</td>";
        $formatted_html .= "<td>" . number_format($cart_item["price"], 2) . "</td>";
        $formatted_html .= "<td>" . number_format($sub_total, 2) . "</td>";
        $formatted_html .= "</tr>";
        $total_price += $cart_item["quantity"] * $cart_item["price"];
    }

    // Create the Total Price Row
    $formatted_html .= "<tr>";
    $formatted_html .= "<td> Estimated Total </td>";
    $formatted_html .= "<td></td><td></td>";
    $formatted_html .= "<td>" . number_format($total_price, 2) . "</td>";
    $formatted_html .= "</tr>";
    $formatted_html .= "</table>";
}

$formatted_html .= "Your booking request (#" . $booking_id . ") has been made successfully. We will contact you at " . htmlspecialchars($email) . " to confirm.";

$conn->close();

$_SESSION['cart'] = [];

$response = [
    "status" => "success",
    "html" => $formatted_html, // Preformatted HTML
];

echo json_encode($response);

?>
