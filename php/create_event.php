<?php
session_start();
include "connect.php";

if (!isset($_SESSION["user_id"])) {
    die("Not logged in.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $location = $_POST["location"];
    $created_by = $_SESSION["user_id"];

    $sql = "INSERT INTO events (title, description, date, time, location, created_by)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $title, $description, $date, $time, $location, $created_by);

    if ($stmt->execute()) {
        header("Location: ../dashboard.php");
        exit();
    } else {
        echo "Event creation failed: " . $conn->error;
    }
}
?>