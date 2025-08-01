<?php session_start(); include "php/connect.php"; include "includes/navbar.php"; ?>

<form action="php/submit_feedback.php" method="POST">
    <select name="event_id">
        <?php
        $res = $conn->query("SELECT * FROM events");
        while ($event = $res->fetch_assoc()) {
            echo "<option value='{$event['id']}'>{$event['title']}</option>";
        }
        ?>
    </select>
    <textarea name="comment" placeholder="Your feedback"></textarea>
    <input type="number" name="rating" min="1" max="5" required>
    <input type="submit" value="Submit Feedback">
</form>