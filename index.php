<?php include "php/connect.php"; include "includes/navbar.php"; ?>

<h1>Upcoming Events</h1>
<ul>
<?php
$result = $conn->query("SELECT * FROM events ORDER BY date ASC");
while ($row = $result->fetch_assoc()) {
    echo "<li><strong>{$row['title']}</strong> on {$row['date']} at {$row['time']}</li>";
}
?>
</ul><!DOCTYPE html>
<html>
<head>
    <title>Smart Event Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f0f4f8;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }

        h1 {
            color: #333;
            font-size: 36px;
        }

        .button-container {
            margin-top: 40px;
        }

        .btn {
            padding: 15px 30px;
            margin: 10px;
            font-size: 18px;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-register {
            background-color: #3498db;
            color: white;
        }

        .btn-login {
            background-color: #2ecc71;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h1>Welcome to Smart Event Management System</h1>

    <div class="button-container">
        <a href="register.php" class="btn btn-register">Register</a>
        <a href="login.php" class="btn btn-login">Login</a>
    </div>

</body>
</html>