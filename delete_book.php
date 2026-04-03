<?php
session_start();
include("config/db.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM borrowings WHERE book_id=$id");
    $conn->query("DELETE FROM online_bookings WHERE book_id=$id");
    $conn->query("DELETE FROM books WHERE id=$id");
}
header("Location: books.php?deleted=1");
