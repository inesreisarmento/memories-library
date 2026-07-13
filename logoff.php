<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="css/login.css">
    <style>
        .logout-box {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .logout-box h1 { color: #3a66b0; margin-bottom: 15px; font-size: 28px; }
        .logout-box p { color: #666; font-size: 16px; margin-bottom: 25px; }
        .logout-btn {
            display: inline-block;
            background: #3a66b0;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .logout-btn:hover { background: #2e4d8a; }
    </style>
</head>
<body>
<div class="form-container">
    <div class="logout-box">
        <h1>Goodbye!</h1>
        <p>You have been safely disconnected.</p>
        <a href="index.php" class="logout-btn">Go to Homepage</a>
    </div>
</div>
</body>
</html>