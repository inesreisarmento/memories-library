<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('database.php');

if (!isset($_GET['id'])) {
    die("Memory ID not specified.");
}

$id = $_GET['id'];
$memory = null;

foreach ($_SESSION['mock_memories'] ?? [] as $m) {
    if ($m['id'] == $id) {
        $memory = $m;
        break;
    }
}

if (!$memory) {
    echo "Memory not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Memory - <?php echo htmlspecialchars($memory['title']); ?></title>
    <link rel="stylesheet" href="css/view_memory.css">
</head>
<body>
<main class="container">
    <h1><?php echo htmlspecialchars($memory['title']); ?></h1>

    <div class="memory-details">
        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($memory['description'])); ?></p>
        <p><strong>Emotion:</strong> <?php echo htmlspecialchars($memory['type']); ?></p>

        <?php if (!empty($memory['media_path'])):
            $web_path = htmlspecialchars($memory['media_path']);
            $ext = strtolower(pathinfo($web_path, PATHINFO_EXTENSION));
            $image_exts = ['jpg', 'jpeg', 'png', 'gif'];
            ?>
            <div class="memory-media">
                <?php if (in_array($ext, $image_exts)): ?>
                    <img src="<?php echo $web_path; ?>" alt="Memory" style="max-width:100%; height:auto;">
                <?php else: ?>
                    <video controls style="max-width:100%; height:auto;">
                        <source src="<?php echo $web_path; ?>" type="video/<?php echo $ext; ?>">
                        Your browser does not support HTML5 video.
                    </video>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <a href="index.php" class="back-btn">Back To Home Page</a>
</main>
</body>
</html>