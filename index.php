<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Memories</title>
    <link rel="stylesheet" href="css/styles.css" />
    <link rel="stylesheet" href="css/navbar.css" />
</head>
<body>
<header>
    <nav class="navbar">
        <ul>
            <li><a href="categories.php">Categories</a></li>
            <li><a href="create_memories.php">New Memory</a></li>
            <li><a href="profile.php">Profile</a></li>
        </ul>
    </nav>
</header>
<main>
    <div class="gallery" id="gallery1"></div>
    <h1>Memories Library</h1>
    <div class="gallery" id="gallery2"></div>
</main>
<script>
    const gallery1 = document.getElementById('gallery1');
    const gallery2 = document.getElementById('gallery2');
    const emotions = ['joy', 'sadness', 'anger', 'fear', 'disgust'];

    function getImagePath(emotion) {
        return {
            joy: 'images/memory1.png',
            sadness: 'images/memory4.png',
            anger: 'images/memory5.png',
            fear: 'images/memory2.png',
            disgust: 'images/memory3.png'
        }[emotion];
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

    for (let i = 0; i < 80; i++) {
        const emotion = emotions[Math.floor(Math.random() * emotions.length)];
        gallery1.appendChild(createEmotionBall(emotion));
    }

    for (let i = 0; i < 170; i++) {
        const emotion = emotions[Math.floor(Math.random() * emotions.length)];
        gallery2.appendChild(createEmotionBall(emotion));
    }
</script>
</body>
</html>