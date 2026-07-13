<?php
session_start();
include('database.php');

$memories = [];
foreach ($_SESSION['mock_memories'] ?? [] as $m) {
    if ($m['type'] === 'disgust') {
        $memories[] = $m['id'];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disgust Memories Library</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/view_memory.css">
</head>
<body>
<main>
    <h1>Disgust Memories Library</h1>
    <div class="gallery" id="gallery1"></div>
    <a href="index.php" class="back-btn">Back To Home Page</a>
</main>
<script>
    const gallery1 = document.getElementById('gallery1');
    const numImages = 80;

    function getImagePath(emotion) {
        return { disgust: 'images/memory3.png' }[emotion];
    }

    function createEmotionBall(emotion) {
        const a = document.createElement('a');
        a.href = `memory_redirect.php?emotion=${emotion}`;
        const img = document.createElement('img');
        img.src = getImagePath(emotion);
        img.alt = emotion;
        a.appendChild(img);
        return a;
    }

    for (let i = 0; i < numImages; i++) {
        gallery1.appendChild(createEmotionBall('disgust'));
    }
</script>
</body>
</html>