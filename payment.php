<?php
 $book_id = isset($_GET['book_id']) ? $_GET['book_id'] : 0;
session_start();
include("../config/db.php");

if(isset($_POST['pay'])){
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO payments(user_id,amount,payment_method) VALUES(?,?,?)");
    $stmt->bind_param("ids",$user_id,$amount,$method);
    $stmt->execute();
if($book_id != 0){
    $conn->query("INSERT INTO online_bookings(user_id,book_id) VALUES($user_id,$book_id)");
}
    echo "<div class='alert alert-success'>
Payment of KES $amount received.<br>
Notification sent to 0707093765
</div>";
    }
?>
<script>
alert("Payment successful");
</script>
<form method="POST">
Amount (KSH):
<input type="number" name="amount"><br><br>

Payment Method:
<select name="method">
<option>M-Pesa</option>
<option>Card</option>
<option>Cash</option>
</select><br><br>

<button name="pay">Pay</button>
</form>