<?php
session_start();

$allowed = ["full_name", "email", "phone", "event_date", "guests", "venue", "service_id", "notes"];

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $key = $_POST["inputKey"] ?? "";
    $value = $_POST["inputValue"] ?? "";

    if (in_array($key, $allowed, true) && is_string($value)){
        if (!isset($_SESSION["bookingFields"])){
            $_SESSION["bookingFields"] = [];
        }
        $_SESSION["bookingFields"][$key] = trim($value);
    }
}

echo "ok";
?>
