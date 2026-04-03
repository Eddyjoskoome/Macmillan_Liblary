<?php
session_start();
include("../config/db.php");

$book_id=$_GET['id'];
$user_id=$_SESSION['user_id'];

$book=$conn->query("SELECT * FROM books WHERE id=$book_id")->fetch_assoc();

if($book['copies']>0){
$conn->query("INSERT INTO borrowings(user_id,book_id,borrow_date,return_date)
VALUES($user_id,$book_id,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 7 DAY))");
$conn->query("UPDATE books SET copies=copies-1 WHERE id=$book_id");
echo "Book Borrowed!";
}else{
echo "No copies available!";
}
?>
