<?php
// bookingSubmit.php — saves the booking and its dishes, then empties the session list
session_start();
require '../db_connect.php';
if (!isset($conn)) {   // db_connect.php may only define the credentials
    $conn = new mysqli($servername, $username, $password, 'tarilka_db');
}
header('Content-Type: application/json');

$items = $_SESSION['booking_items'] ?? [];

$full_name   = $conn->real_escape_string(trim($_POST['full_name'] ?? ''));
$email       = $conn->real_escape_string(trim($_POST['email'] ?? ''));
$phone       = $conn->real_escape_string(trim($_POST['phone'] ?? ''));
$event_date  = $conn->real_escape_string($_POST['event_date'] ?? '');
$event_time  = $conn->real_escape_string($_POST['event_time'] ?? '');
$guest_count = intval($_POST['guests'] ?? 0);
$venue       = $conn->real_escape_string(trim($_POST['address'] ?? ''));
$service_id  = intval($_POST['service_id'] ?? 0);
$notes       = $conn->real_escape_string(trim($_POST['notes'] ?? ''));

$errors = [];
if ($full_name === '')                                         $errors[] = 'Enter your name.';
if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
if ($phone === '')                                             $errors[] = 'Enter a phone number.';
if ($event_date === '' || $event_date < date('Y-m-d'))         $errors[] = 'Choose a date that is today or later.';
if ($event_time === '')                                        $errors[] = 'Choose a start time.';
if ($guest_count < 1)                                          $errors[] = 'Enter the number of guests.';
if ($venue === '')                                             $errors[] = 'Enter the event address.';
if ($service_id < 1)                                           $errors[] = 'Choose a service.';
if (!$items)                                                   $errors[] = 'Add at least one dish from the menu.';

if ($errors) {
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// user_id and service_id are nullable in your table; guests can book without an account
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'NULL';

$conn->begin_transaction();
try {
    $sql = "INSERT INTO bookings
              (user_id, service_id, full_name, email, phone, event_date, event_time, guest_count, venue, notes)
            VALUES
              ($user_id, $service_id, '$full_name', '$email', '$phone', '$event_date', '$event_time', $guest_count, '$venue', '$notes')";
    if (!$conn->query($sql)) throw new Exception($conn->error);
    $booking_id = $conn->insert_id;

    foreach ($items as $id => $it) {
        $id  = intval($id);
        $qty = intval($it['qty']);
        $sql = "INSERT INTO booking_items (booking_id, menu_item_id, quantity)
                VALUES ($booking_id, $id, $qty)";
        if (!$conn->query($sql)) throw new Exception($conn->error);
    }
    $conn->commit();
    $_SESSION['booking_items'] = [];
    echo json_encode(['ok' => true, 'booking_id' => $booking_id]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['ok' => false, 'errors' => ['Could not save the booking. Please try again.']]);
}
