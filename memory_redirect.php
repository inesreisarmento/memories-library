<?php
session_start();
include('database.php');

if (!isset($_GET['emotion'])) {
    die("No emotion specified.");
}

$emotion = $_GET['emotion'];
$allowed_emotions = ['joy', 'sadness', 'anger', 'fear', 'disgust'];
if (!in_array($emotion, $allowed_emotions)) {
    die("Invalid emotion.");
}

// Procura memórias locais associadas à emoção filtrada
$memories = $_SESSION['mock_memories'] ?? [];
$ids = [];
foreach ($memories as $memory) {
    if ($memory['type'] === $emotion) {
        $ids[] = $memory['id'];
    }
}

if (!empty($ids)) {
    $random_id = $ids[array_rand($ids)];
    header("Location: view_memory.php?id=" . $random_id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empty Core</title>
    <link rel="stylesheet" href="css/login.css">
    <style>
        .alert-container {
            background: rgba(58, 102, 176, 0.70); /* Densidade de cor exata a 70% do teu azul principal */
            color: white;
            padding: 40px;
            border-radius: 24px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(4px);
        }
        .alert-container h2 { color: white; margin-top: 0; font-size: 26px; }
        .alert-container p { font-size: 16px; margin-bottom: 30px; opacity: 0.9; }
        .alert-btn {
            display: inline-block;
            background: white;
            color: #3a66b0;
            padding: 12px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .alert-btn:hover { transform: scale(1.05); }
    </style>
</head>
<body>
<div class="form-container">
    <div class="alert-container">
        <h2>No Memories Found</h2>
        <p>This emotion sphere does not have a core memory assigned to it yet.</p>
        <a href="index.php" class="alert-btn">Back To Home Page</a>
    </div>
</div>
</body>
</html>