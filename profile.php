<?php
session_start();
include('database.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$user) {
    die("Erro ao obter os dados do utilizador.");
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
<main class="profile-container">
    <h1>My Profile</h1>
    <div class="profile-content">
        <div class="buttons">
            <a href="settings.php" class="btn">Settings</a>
            <a href="my_memories.php" class="btn">My memories</a>
            <a href="logoff.php" class="btn">Logout</a>
        </div>
        <div class="profile-photo">
            <img src="<?php echo htmlspecialchars($user['avatar'] ? $user['avatar'] : 'images/avatar1.png'); ?>" alt="Profile Photo">
        </div>
    </div>
    <a href="index.php" class="back-btn">Back To Home Page</a>
</main>
</body>
</html>