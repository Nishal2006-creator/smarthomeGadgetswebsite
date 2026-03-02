<?php
session_start();
include 'db.php'; // database connection

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['password']) { // plain text check (can change to password_verify if hashed)
            $_SESSION['admin'] = $row['username'];
            header("Location: admin.php");
            exit();
        } else {
            header("Location:index.html");
            exit();
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - NSP Gadgets</title>
<link rel="stylesheet" href="css/styles.css">
<style>
    /* Reset + Video Background */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: Arial, sans-serif;
        overflow: hidden;
    }
    video#bg-video {
        position: fixed;
        right: 0;
        bottom: 0;
        min-width: 100%;
        min-height: 100%;
        z-index: -1;
        object-fit: cover;
    }

    /* Glassmorphism Box */
    main {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 350px;
        padding: 40px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        color: #fff;
        text-align: center;
        overflow: hidden;
    }

    /* Neon Border Animation */
    main::before {
        content: "";
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        border-radius: 22px;
        background: linear-gradient(270deg, #ff00ff, #00ffff, #ff00ff);
        background-size: 600% 600%;
        z-index: -1;
        filter: blur(10px);
        animation: neonGlow 8s ease infinite;
    }

    @keyframes neonGlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    h2 {
        margin-bottom: 20px;
        font-size: 24px;
        letter-spacing: 1px;
        text-shadow: 0 0 10px #00ffff;
    }

    input {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
        border: none;
        border-radius: 10px;
        outline: none;
        font-size: 14px;
    }

    input[type="text"], input[type="password"] {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    input::placeholder {
        color: #ddd;
    }

    button {
        width: 95%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        background: linear-gradient(135deg, #ff00ff, #00ffff);
        color: white;
        transition: 0.3s;
        box-shadow: 0 0 15px rgba(0, 255, 255, 0.6);
    }

    button:hover {
        background: linear-gradient(135deg, #00ffff, #ff00ff);
        transform: scale(1.05);
        box-shadow: 0 0 25px rgba(255, 0, 255, 0.8);
    }

    p {
        margin-top: 15px;
        font-size: 14px;
        color: #ff6961;
    }
</style>
</head>
<body>

<!-- Background Video -->
<video autoplay muted loop id="bg-video">
    <source src="video\login.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<!-- Neon Glassmorphism Login Form -->
<main>
    <h2>Admin Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <?php if (isset($error)) echo "<p>$error</p>"; ?>
</main>

</body>
</html>
