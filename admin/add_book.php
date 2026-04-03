<?php
include("config/db.php");

if($_POST){

$title=$_POST['title'];
$author=$_POST['author'];
$year=$_POST['year'];
$category=$_POST['category'];
$image=$_POST['image'];

$conn->query("INSERT INTO books(title,author,year,category,image)
VALUES('$title','$author','$year','$category','$image')");

echo "Book Added Successfully";

}
?>

<form method="POST">

<input name="title" placeholder="Book Title">

<input name="author" placeholder="Author">

<input name="year" placeholder="Year">

<input name="category" placeholder="Category">

<input name="image" placeholder="Image name">

<button>Add Book</button>

</form>