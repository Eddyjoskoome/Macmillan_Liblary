<?php
include("config/db.php");

$books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc();
$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();
$borrowed = $conn->query("SELECT COUNT(*) as total FROM borrowings")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2 class="mb-4">Library Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h4>Total Books</h4>
<h2><?php echo $books['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white">
<div class="card-body">
<h4>Total Users</h4>
<h2><?php echo $users['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-warning text-dark">
<div class="card-body">
<h4>Borrowed Books</h4>
<h2><?php echo $borrowed['total']; ?></h2>
</div>
</div>
</div>

</div>
</div>

</body>
</html>