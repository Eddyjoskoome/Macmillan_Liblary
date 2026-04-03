<?php
session_start();
include("config/db.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = intval($_SESSION['user_id']);
if (isset($_GET['book_id'])) {
    $bid = intval($_GET['book_id']);
    $conn->query("INSERT INTO borrowings (user_id, book_id, status, borrow_date) VALUES ($uid, $bid, 'borrowed', CURDATE())");
    $conn->query("INSERT INTO payments (user_id, amount, status) VALUES ($uid, 100, 'not paid')");
}
header("Location: history.php?borrowed=1");
