<?php session_start(); include "php/connect.php"; include "includes/navbar.php"; ?>

<h2>Available Events</h2>
<ul>
<?php
$result = $conn->query("SELECT * FROM events ORDER BY date ASC");
while ($row = $result->fetch_assoc()) {
    echo "<li>
            <b>{$row['title']}</b> - {$row['date']} 
            <a href='php/register_event.php?event_id={$row['id']}'>Register</a>
          </li>";
}
?>
</ul>