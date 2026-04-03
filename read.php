<?php
include("config/db.php");

if(isset($_GET['book_id'])){
    $id = $_GET['book_id'];

    $book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();

    if($book['type'] == 'online'){
        echo "<h3>".$book['title']."</h3>";
        echo "<iframe src='uploads/".$book['file_path']."' width='100%' height='600px'></iframe>";
    } else {
        echo "<h3>This is a physical book. Borrow it from library.</h3>";
    }
}
?>