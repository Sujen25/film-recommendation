<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user/dashboard.php");
    exit;
} elseif (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome to MovieFlix</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #141414;
            color: white;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(135deg, rgba(20,20,20,0.9) 0%, rgba(229, 9, 20, 0.2) 100%), url('assets/bg.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .hero h1 {
            font-size: 4rem;
            color: #e50914;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.8);
        }

        .hero p {
            font-size: 1.5rem;
            margin-top: 15px;
            margin-bottom: 40px;
            color: #dcdcdc;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .btn-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-group a {
            display: inline-block;
            margin: 10px;
            padding: 16px 40px;
            background-color: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.4);
        }

        .btn-group a:hover {
            background-color: #b20710;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(229, 9, 20, 0.6);
        }

        .footer {
            background-color: #000;
            color: #666;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #333;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.2rem;
            }

            .btn-group a {
                padding: 14px 30px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="hero">
        <h1>🎬 SMovies </h1>
        <p>Your personal movie recommendation companion</p>
        <div class="btn-group">
            <a href="user/login.php">User Login</a>
            <a href="admin/login.php">Admin Login</a>
        </div>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> Sujen Movies. All Rights Reserved.
    </div>

</body>
</html>
