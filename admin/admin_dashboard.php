<?php
include("config/db.php");
session_start();

if(!isset($_SESSION['admin'])){
header("Location:admin_login.php");
}
?>

<h2>Admin Dashboard</h2>

<a href="add_book.php">Add New Book</a>