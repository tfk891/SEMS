<?php
session_start();
include "connect.php";

$user_id = $_SESSION["user_id"];
$event_id = $_GET["event_id"];

$sql = "INSERT INTO registrations (user_id, event_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
header("Location: ../events.php");
?>