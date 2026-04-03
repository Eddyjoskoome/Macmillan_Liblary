<?php
include("config/db.php");

$conn->query("UPDATE borrowings SET status='not returned' WHERE user_id=1");

header("Location: branches.php");
?>