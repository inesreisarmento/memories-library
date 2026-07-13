<?php
session_start();
include('database.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $user_id = $_SESSION['user_id'];
    $media_path = null;

    if (!empty($_FILES['media']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];
        $max_size = 2 * 1024 * 1024;

        if ($_FILES['media']['size'] > $max_size) {
            die("The file exceeds 2MB.");
        }

        if (!in_array($_FILES['media']['type'], $allowed_types)) {
            die("Invalid file type.");
        }

        // Validação extra anti-hacking: Verifica se é mesmo uma imagem real
        if (strpos($_FILES['media']['type'], 'image/') === 0) {
            if (!@getimagesize($_FILES['media']['tmp_name'])) {
                die("Fake image file detected.");
            }
        }

        $media_dir = "uploads/";
        if (!file_exists($media_dir)) {
            mkdir($media_dir, 0777, true);
        }

        $ext = pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION);
        $media_path = $media_dir . uniqid() . "_" . bin2hex(random_bytes(4)) . "." . $ext;

        if (!move_uploaded_file($_FILES['media']['tmp_name'], $media_path)) {
            die("Error uploading file.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO memories (user_id, title, description, type, media_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $title, $description, $type, $media_path);

    if ($stmt->execute()) {
        header("Location: index.php?success=1");
        exit();
    } else {
        die("Error inserting memory.");
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Memory</title>
    <link rel="stylesheet" href="css/create_memories.css">
</head>
<body>
<main class="container">
    <h1>New Memory</h1>
    <div class="content">
        <form method="POST" enctype="multipart/form-data" class="memory-form">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="file" name="media" accept="image/*,video/*">

            <div class="emotions">
                <h2>Choose emotion</h2>
                <div class="emotion-grid">
                    <label>
                        <input type="radio" name="type" value="joy" required hidden>
                        <img src="images/alegria.png" alt="Joy">
                        <p style="color: #ff00ff;">Joy</p>
                    </label>
                    <label>
                        <input type="radio" name="type" value="sadness" hidden>
                        <img src="images/tristeza.png" alt="Sadness">
                        <p style="color: #3399ff;">Sadness</p>
                    </label>
                    <label>
                        <input type="radio" name="type" value="anger" hidden>
                        <img src="images/raiva.png" alt="Anger">
                        <p style="color: #ff3333;">Anger</p>
                    </label>
                    <label>
                        <input type="radio" name="type" value="fear" hidden>
                        <img src="images/medo.png" alt="Fear">
                        <p style="color: #cc66ff;">Fear</p>
                    </label>
                    <label>
                        <input type="radio" name="type" value="disgust" hidden>
                        <img src="images/repulsa.png" alt="Disgust">
                        <p style="color: #66cc33;">Disgust</p>
                    </label>
                </div>
            </div>

            <button type="submit">Send</button>
        </form>
    </div>
    <a href="index.php" class="back-btn">Back To Home Page</a>
</main>
</body>
</html>