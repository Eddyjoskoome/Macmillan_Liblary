<?php
include("config/db.php");
session_start();

if($_POST){

$email=$_POST['email'];
$password=$_POST['password'];

$q=$conn->query("SELECT * FROM users WHERE email='$email' AND role='admin'");

$user=$q->fetch_assoc();

if($user){

$_SESSION['admin']=$user['id'];
header("Location:admin_dashboard.php");

}else{

echo "Invalid Admin Login";

}

}
?>

<form method="POST">

<input name="email" placeholder="Admin Email">
<input type="password" name="password" placeholder="Password">

<button>Login</button>

</form>