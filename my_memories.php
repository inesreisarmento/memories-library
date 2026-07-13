<?php
session_start();
include('database.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Filtra as memórias locais do utilizador logado
$all_memories = $_SESSION['mock_memories'] ?? [];
$memories = [];
foreach ($all_memories as $m) {
    if ($m['user_id'] == $user_id) {
        $memories[] = $m;
    }
}

$emotionImages = [
        'joy' => 'images/memory1.png',
        'sadness' => 'images/memory4.png',
        'anger' => 'images/memory5.png',
        'fear' => 'images/memory2.png',
        'disgust' => 'images/memory3.png',
];
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Memories</title>
    <link rel="stylesheet" href="css/view_memory.css">
</head>
<body>
<main class="container">
    <h1>My Memories</h1>

    <div class="gallery" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
        <?php foreach ($memories as $memory): ?>
            <?php $image = isset($emotionImages[$memory['type']]) ? $emotionImages[$memory['type']] : 'images/default.png'; ?>
            <a href="view_memory.php?id=<?php echo $memory['id']; ?>" style="text-decoration: none;">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($memory['type']); ?>" style="width: 80px; height: auto;">
            </a>
        <?php endforeach; ?>

        <?php if (empty($memories)): ?>
            <p style="margin-top: 20px;">You haven't added any memories yet.</p>
        <?php endif; ?>
    </div>

    <a href="index.php" class="back-btn">Back To Home Page</a>
</main>
</body>
</html>