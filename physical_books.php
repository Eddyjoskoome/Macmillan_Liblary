<?php
include("config/db.php");
$result = $conn->query("SELECT * FROM books WHERE type='physical'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Physical Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>Physical Books</h2>
<div class="card shadow p-4 mb-4">
<h3>📚 Physical Books Available</h3>
<p>Borrow books from any Macmillan Library branch.</p>
</div>
<table class="table table-bordered">
<tr>
<th>Title</th>
<th>Author</th>
<th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>