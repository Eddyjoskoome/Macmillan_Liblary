<?php
include("config/db.php");

$result = $conn->query("SELECT * FROM books WHERE type='online'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Online Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h2>Online Books</h2>

<table class="table table-bordered">
<tr>
<th>Title</th>
<th>Author</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td>
<a href="student/payment.php?book_id=<?php echo $row['id']; ?>" class="btn btn-primary">
Book & Pay
</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>