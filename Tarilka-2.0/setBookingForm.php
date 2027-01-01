<?php
session_start();
include 'db_connect.php';

$response = [
    "success" => "success",
    "errors" => [],
    "formFields" => [],
];

function clean_input($data)
{
    return trim(strip_tags((string) $data));
}

function validate_field($field, $regex, $errorMessage = "*invalid")
{
    global $response;

    if (isset($response["formFields"][$field]) && !isset($response["errors"][$field])) {
        if (!preg_match($regex, $response["formFields"][$field])) {
            $response["errors"][$field] = $errorMessage;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Required fields (notes is optional)
    $required = ["full_name", "email", "phone", "event_date", "guests", "venue", "service_id"];
    foreach ($required as $field) {
        $value = clean_input($_POST[$field] ?? "");
        if ($value === "") {
            $response["errors"][$field] = "*required";
        } else {
            $response["formFields"][$field] = $value;
        }
    }
    $response["formFields"]["notes"] = clean_input($_POST["notes"] ?? "");

    // 2. Format checks
    validate_field("full_name", "/^\p{L}+(?:[-' ]?\p{L}+)*$/u");
    validate_field("phone", "/^[0-9+\-\s()]{7,20}$/");
    validate_field("venue", "/^[\p{L}0-9\s,.'\"\/#-]{3,200}$/u");

    if (isset($response["formFields"]["email"]) && !isset($response["errors"]["email"])) {
        if (!filter_var($response["formFields"]["email"], FILTER_VALIDATE_EMAIL)) {
            $response["errors"]["email"] = "*invalid";
        }
    }

    // Date: real date, today or later
    if (isset($response["formFields"]["event_date"]) && !isset($response["errors"]["event_date"])) {
        $d = DateTime::createFromFormat("Y-m-d", $response["formFields"]["event_date"]);
        $validDate = $d && $d->format("Y-m-d") === $response["formFields"]["event_date"];
        if (!$validDate) {
            $response["errors"]["event_date"] = "*invalid";
        } elseif ($d < new DateTime("today")) {
            $response["errors"]["event_date"] = "*must be in the future";
        }
    }

    // Guests: whole number, minimum 4
    if (isset($response["formFields"]["guests"]) && !isset($response["errors"]["guests"])) {
        if (!ctype_digit($response["formFields"]["guests"]) || (int) $response["formFields"]["guests"] < 4) {
            $response["errors"]["guests"] = "*minimum 4";
        }
    }

    // Service must exist in the services table
    if (isset($response["formFields"]["service_id"]) && !isset($response["errors"]["service_id"])) {
        $sid = (int) $response["formFields"]["service_id"];
        $stmt = $conn->prepare("SELECT id FROM services WHERE id = ?");
        $stmt->bind_param("i", $sid);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $response["errors"]["service_id"] = "*invalid";
        }
        $stmt->close();
    }

    // Notes length
    if (mb_strlen($response["formFields"]["notes"]) > 1000) {
        $response["errors"]["notes"] = "*too long (max 1000)";
    }

    // if (!empty($response["errors"])) {
    //     $response["success"] = "failure";
    // } else {
    //     // Store validated data in session for place_booking.php
    //     $_SESSION["bookingFields"] = $response["formFields"];
    // }



   // PAYMENT PART, card details will never be stored
   $card = [
    "cname" => clean_input($_POST["cname"] ?? ""),
    "ccnum" => preg_replace('/[\s-]/', '', (string) ($_POST["ccnum"] ?? "")),
    "expmonth" => clean_input($_POST["expmonth"] ?? ""),
    "expyear" => clean_input($_POST["expyear"] ?? ""),
    "cvv" => clean_input($_POST["cvv"] ?? ""),
   ];

   foreach ($card as $field => $value){
    if($value === ""){
        $response["errors"][$field] = "*required";
    }
   }

   if(!isset($response["errors"]["cname"]) &&
        !preg_match("/^\p{L}+(?:[-' .]?\p{L}+)*$/u", $card["cname"])){
            $response["errors"]["cname"] = "*invalid";
    }

    if (!isset($response["errors"]["ccnum"])){
        if (!ctype_digit($card["ccnum"])){
            $response["errors"]["ccnum"] = "*wrong format";
        }elseif (strlen($card["ccnum"]) < 13 || strlen($card["ccnum"]) > 19){
            $response['errors']["ccnum"] = "*invalid length";
        }elseif (!is_valid_luhn($card['ccnum'])){
            $response['errors']['ccnum'] = '*not a valid card';
        }
    }

    if(!isset($response['errors']['cvv']) && !preg_match('/^\d{3,4}$/', $card['cvv'])){
        $response['errors']['cvv'] = '*invalid';
    }

    //expired: not the past dates
    if (!isset($response['errors']['expmonth']) && !isset($response['errors']['expyear'])){
        $m = (int) $card['expmonth'];
        $y = (int) $card['expyear'];
        if($m < 1 || $m > 12){
            $response['errors']['expmonth'] = '*invalid';
        }elseif ($y < (int) date('Y') || sprintf("%04d%02d", $y, $m) < date("Ym")) {
            $response['errors']['expyear'] = '*your card is expired';
        }
    }

    //result
    if(!empty($response['errors'])){
        $response["success"] = 'failure';
        unset($_SESSION['validBooking']);
    }else{
        $_SESSION['bookingFields'] = $response['formFields'];
        $_SESSION['validBooking'] = $response['formFields'];
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
        
}

function is_valid_luhn($number){
    $sum = 0;
    $double = false;
    for ($i = strlen($number) - 1; $i >= 0; $i--){
        $digit = (int) $number[$i];
        if($double){
            $digit *= 2;
            if($digit > 9) $digit -= 9;
        }
        $sum += $digit;
        $double = !$double;
    }
    return $sum % 10 === 0;
}
