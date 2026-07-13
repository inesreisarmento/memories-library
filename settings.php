<?php
session_start();
include('database.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = $_POST['username'];
    $new_password = $_POST['password'];
    $avatar = $_POST['avatar'];

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, avatar = ? WHERE id = ?");
        $stmt->bind_param("sssi", $new_username, $hashed_password, $avatar, $user_id);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, avatar = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_username, $avatar, $user_id);
        $stmt->execute();
        $stmt->close();
    }

    $_SESSION['message'] = "Changes saved successfully.";
    header("Location: settings.php");
    exit();
}

$stmt = $conn->prepare("SELECT username, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("Erro ao obter os dados do utilizador.");
}

$avatars = ['avatar1.png', 'avatar2.png', 'avatar3.png', 'avatar4.png', 'avatar5.png'];
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link rel="stylesheet" href="css/settings.css">
</head>
<body>
<main class="settings-container">
    <h1>Settings</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="success-message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <form method="POST" class="settings-form">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label>New Password (leave blank to keep current):</label>
        <input type="password" name="password">

        <label>Choose Avatar:</label>
        <div class="avatar-selection">
            <?php foreach ($avatars as $av): ?>
                <label>
                    <input type="radio" name="avatar" value="images/<?php echo $av; ?>"
                            <?php echo ($user['avatar'] === "images/$av") ? 'checked' : ''; ?>>
                    <img src="images/<?php echo $av; ?>" alt="Avatar" class="avatar-img">
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit">Save Changes</button>
    </form>

    <a href="profile.php" class="back-btn">Back to Profile</a>
</main>
</body>
</html>