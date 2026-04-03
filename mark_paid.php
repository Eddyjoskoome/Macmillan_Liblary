<?php
session_start();
include("config/db.php");
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("UPDATE payments SET status='paid' WHERE borrowing_id=$id OR id=$id");
}
header("Location: branches.php");
