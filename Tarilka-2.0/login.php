<?php
    session_start();
    header('Content-Type: application/json');
    include 'db_connect.php';

    if($_SERVER['REQUEST_METHOD'] !== 'POST') {
        // http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'invalid request'
        ]);
        exit;
    }

    $login = trim($_POST['full_name'] ?? ''); //full_name or email

    $password = $_POST['password'] ?? '';

    if($login === '' || $password === ''){
        echo json_encode([
            'success' => false,
            'message' => 'Please enter your name and password'
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, full_name, password_hash, avatar FROM users WHERE full_name = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    if($row && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $row['id'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['avatar'] = $row['avatar'] ?? '';
        echo json_encode([
            'success' => true,
            'message' => 'Logged In Successfully! '
        ]);
    }else {
        echo json_encode([
            'success' => false,
            'message' => 'You entered incorrect name or password'
        ]);
    }


?>
