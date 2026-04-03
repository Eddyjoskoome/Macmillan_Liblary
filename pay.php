<?php
session_start(); include("config/db.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$uid=$_SESSION['user_id'];
$owed=$conn->query("SELECT SUM(amount) as t FROM payments WHERE user_id=$uid AND status='not paid'")->fetch_assoc()['t']??0;
$success='';
if(isset($_POST['pay'])){
  $method=$conn->real_escape_string($_POST['method']);
  $conn->query("UPDATE payments SET status='paid',payment_method='$method' WHERE user_id=$uid AND status='not paid'");
  $success=$method; $owed=0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payment — Macmillan Library</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include("navbar.php"); ?>
<div class="page-hdr"><div class="container"><div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Billing</div><h2>Pay Balance</h2></div></div>
<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">
  <div style="max-width:540px;">
  <?php if($success): ?>
    <div class="alert alert-success mb-4">Payment intent recorded via <?= htmlspecialchars($success) ?>. Please complete payment using the instructions below.</div>
    <div class="pay-card">
      <h4 style="margin-bottom:1.25rem;">Payment Instructions</h4>
      <?php if($success==='M-Pesa'): ?>
        <div class="pay-instructions">
          <div class="pay-instructions__method">Send M-Pesa to</div>
          <div class="pay-instructions__number">0707 093 765</div>
          <div style="font-size:0.78rem;color:var(--muted);margin-top:0.35rem;">Account: Macmillan Library</div>
        </div>
        <p style="font-size:0.85rem;color:var(--muted);line-height:1.7;margin-bottom:1.5rem;">After sending, screenshot your M-Pesa confirmation and send it to <a href="https://wa.me/254707093765" style="color:var(--ink);">WhatsApp 0707 093 765</a> for verification by a librarian.</p>
      <?php elseif($success==='Cash'): ?>
        <p style="font-size:0.88rem;color:var(--muted);line-height:1.7;margin-bottom:1.5rem;">Please visit any Macmillan Library branch to pay in cash. Ask the librarian to mark your account as cleared.</p>
      <?php else: ?>
        <p style="font-size:0.88rem;color:var(--muted);line-height:1.7;margin-bottom:1.5rem;">Card payments are processed at the branch. Please visit your nearest branch with your card.</p>
      <?php endif; ?>
      <a href="history.php" class="btn btn-dark">Back to My Books</a>
    </div>
  <?php elseif($owed<=0): ?>
    <div class="pay-card">
      <div class="alert alert-success">Your account has no outstanding balance.</div>
      <a href="history.php" class="btn btn-gold mt-4" style="display:inline-flex;margin-top:1.5rem;">Back to My Books</a>
    </div>
  <?php else: ?>
    <div class="pay-card">
      <div style="font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--muted);">Amount Due</div>
      <div class="pay-card__amount"><sup>KES</sup> <?= number_format($owed,0) ?></div>
      <p style="font-size:0.85rem;color:var(--muted);margin-bottom:1.75rem;line-height:1.65;">Select how you would like to pay and we will show you the instructions to complete the payment.</p>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Payment Method</label>
          <select name="method" class="form-control">
            <option value="M-Pesa">M-Pesa</option>
            <option value="Card">Card at Branch</option>
            <option value="Cash">Cash at Branch</option>
          </select>
        </div>
        <button name="pay" type="submit" class="btn btn-gold w-full" style="justify-content:center;">Get Payment Instructions</button>
      </form>
    </div>
    <p style="font-size:0.78rem;color:var(--muted);margin-top:1.25rem;line-height:1.6;">
      For help: <a href="mailto:nicolemaingi6@gmail.com" style="color:var(--ink);">nicolemaingi6@gmail.com</a> · <a href="https://wa.me/254707093765" style="color:var(--ink);">WhatsApp 0707 093 765</a>
    </p>
  <?php endif; ?>
  </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>
