<?php
session_start();
include("config/db.php");
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("UPDATE borrowings SET status='returned', return_date=CURDATE() WHERE id=$id");
}
$ref = (isset($_GET['ref']) && $_GET['ref'] === 'admin') ? 'admin/dashboard.php' : 'branches.php';
header("Location: $ref");
