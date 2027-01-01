<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION['id'])){
    http_response_code(401);
    exit;
}
$avatar = basename($_GET['avatar'] ?? '');

if ($avatar === '' || !is_file(__DIR__ . '/images/avatars/' . $avatar)) {
    http_response_code(400);
    exit;
}
$user_id = (int) $_SESSION['id'];
$stmt = $conn->prepare("UPDATE users SET avatar = ? WHERE id = ?");
$stmt -> bind_param("si", $avatar, $user_id);
$stmt->execute();
$stmt->close();
$conn->close();

$_SESSION['avatar'] = $avatar;


$src = htmlspecialchars('images/avatars/' . $avatar . '?v=' . filemtime(__DIR__ . '/images/avatars/' . $avatar), ENT_QUOTES);
echo "<img class='profile-avatar' src='$src' title='Change Avatar' alt='Avatar'>";


?>
