<?php
include("config/db.php");

$conn->query("UPDATE payments SET status='not paid' WHERE user_id=1");

header("Location: branches.php");
?>