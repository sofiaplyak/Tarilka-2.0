<?php
    session_start();
    header('Content-Type: application/json');
    
    include 'db_connect.php';

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        echo json_encode([
            'success' => false,
            'message' => 'You are doing something wrong...'
        ]);
        exit;
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    function fail($msg){
        echo json_encode([
            'success' => false,
            'message' => $msg
        ]);
        exit;
    }

    if($full_name === '' || strlen($full_name) > 120) fail('Please enter your full name');
        if(!preg_match("/^\p{L}+(?:[-' ]?\p{L}+)*$/u", $full_name)) fail('Name can only consist of letters, spaces, hyphens and apostrophes.');
    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) fail('Please enter a valid email');
    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{6,30}$/', $phone)) fail('Please enter a valid phone number.');
    if (strlen($password) < 8) fail('Password must be at least 8 characters.');

    $phoneParam = ($phone === '') ? null : $phone;

    // duplicates
    $check = $conn->prepare("SELECT full_name, email, phone FROM users WHERE full_name = ? OR email = ? OR phone = ?");
    $check->bind_param("sss", $full_name, $email, $phoneParam);
    $check->execute();
    $res = $check->get_result();
    while ($row = $res->fetch_assoc()) {
        if (strcasecmp($row['full_name'], $full_name) === 0) fail('This name is already used in our system.');
        if (strcasecmp($row['email'], $email) === 0)         fail('This email is already registered.');
        if ($phoneParam !== null && $row['phone'] === $phoneParam) fail('This phone number is already used.');
    }
    $check->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
    $ins->bind_param("ssss", $full_name, $email, $phoneParam, $hash);

    if(!$ins->execute()){
        fail('There were some issues creating your profile....');
    }
    $newId = $conn->insert_id;
    $ins->close();
    $conn->close();

    //login the new user straight away
    session_regenerate_id(true);
    $_SESSION['id'] = $newId;
    $_SESSION['full_name'] = $full_name;

    echo json_encode([
        'success' => true,
        'message' => 'You are the part of Tarilka family now'
    ]);






?>

