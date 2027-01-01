<?php

$formatted_html = "";

session_start();

$user_id = $_SESSION["id"] ?? 0;
$total_price = 0;

include '../db_connect.php';
//booking fields 
$fields = $_SESSION['validBooking'] ?? [];


// Booking details are posted from the form on booking.php
$full_name   = trim($fields['full_name'] ?? '');
$email       = trim($fields['email'] ?? '');
$phone       = trim($fields['phone'] ?? '');
$event_date  = trim($fields['event_date'] ?? '');
$guest_count = (int)($fields['guests'] ?? 0);
$service_id  = !empty($fields['service_id']) ? (int)$fields['service_id'] : null;
$venue       = trim($fields['venue'] ?? '');
$notes       = trim($fields['notes'] ?? '');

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

$formatted_html .= "<span class='close' onclick='closeBookingSuccessModal()'>&times;</span>
                        <h3 id='booking_success_title'>Booking received!</h3>
                        <p class='mb-1'>Your Booking ID</p>
                        <p class='booking-id'>#" . $booking_id . "</p>";

// Add the menu items from the cart (the cart can be empty: a booking without chosen dishes is allowed)
if (!empty($_SESSION['cart'])) {

    $formatted_html .= "<table style=\"cart-table\">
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
    $formatted_html .= "<td><strong> Estimated Total </strong></td>";
    $formatted_html .= "<td></td><td></td>";
    $formatted_html .= "<td><strong>" . number_format($total_price, 2) . "</strong></td>";
    $formatted_html .= "</tr>";
    $formatted_html .= "</table>";
}

$formatted_html .= "<p class='mt-3'>Our team has received your request and will contact you at <strong>"
                        . htmlspecialchars($email) . "</strong> to confirm.</p>
                    <div class='d-flex justify-content-center gap-2 flex-wrap mt-3'>
                        <a href='tarilkaMenu.php' class='btn'>Back to Menu</a>
                        <a href='userAccount.php' class='btn'>Your Tarilka</a>
                    </div>";
$conn->close();

$_SESSION['cart'] = [];
$_SESSION['bookingFields'] = [];
unset($_SESSION['validBooking']);

$response = [
    "status" => "success",
    "booking_id" => $booking_id,
    "html" => $formatted_html, // Preformatted HTML
];

echo json_encode($response);

?>
