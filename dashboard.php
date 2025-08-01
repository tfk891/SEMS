<?php
session_start();
include "php/connect.php";
include "includes/navbar.php";

// Show logged-in user role (for debugging)
echo "<div style='padding:10px; background:#f2f2f2;'>Logged in as: <strong>" . $_SESSION["role"] . "</strong></div>";

// Check permission
if (!isset($_SESSION["user_id"])) {
    echo "You are not logged in. <a href='login.php'>Login here</a>";
    exit;
}

if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "organizer") {
    echo "<div style='color:red; padding:15px;'>Access denied. Only Admin or Organizer can create events.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Create a New Event</h2>
    <form action="php/create_event.php" method="POST">
        <label>Event Title:</label>
        <input type="text" name="title" required> 

        <label>Description:</label>
        <textarea name="description" rows="4"></textarea>

        <label>Date:</label>
        <input type="date" name="date" required>

        <label>Time:</label>
        <input type="time" name="time" required>

        <label>Location:</label>
        <input type="text" name="location" required>

        <input type="submit" value="Create Event">
    </form>
</div>

</body>
</html>