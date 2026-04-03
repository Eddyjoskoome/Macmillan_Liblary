<?php
session_start();
include("../config/db.php");
if($_SESSION['role']!="student"){
    header("Location: ../login.php");
}
$result=$conn->query("SELECT * FROM books");
?>

<h2>Student Dashboard</h2>
<a href="../logout.php">Logout</a><br><br>

<table border="1">
<tr>
<th>Title</th>
<th>Type</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['type']; ?></td>
<td>
<?php if($row['type']=="physical"){ ?>
<a href="borrow.php?id=<?php echo $row['id']; ?>">Borrow</a>
<?php }else{ ?>
<a href="../uploads/<?php echo $row['file_path']; ?>" target="_blank">Download</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
