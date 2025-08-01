<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST["event_id"];
    $user_id = $_SESSION["user_id"];
    $comment = $_POST["comment"];
    $rating = $_POST["rating"];

    $sql = "INSERT INTO feedback (event_id, user_id, comment, rating) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisi", $event_id, $user_id, $comment, $rating);
    $stmt->execute();
    header("Location: ../index.php");
}
?>