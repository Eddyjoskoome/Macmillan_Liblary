<?php
session_start(); include("config/db.php");
$error = '';
if(isset($_POST['login'])){
  $email = $conn->real_escape_string($_POST['email']);
  $pass  = $conn->real_escape_string($_POST['password']);
  $q = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
  if($q->num_rows>0){
    $u=$q->fetch_assoc();
    $_SESSION['user_id']=$u['id']; $_SESSION['role']=$u['role']; $_SESSION['name']=$u['full_name'];
    header("Location: index.php"); exit;
  } else { $error='Incorrect email or password.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — Macmillan Library</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="auth-layout">
  <div class="auth-panel">
    <div class="auth-panel__bg"></div>
    <div class="auth-panel__overlay"></div>
    <div class="auth-panel__content">
      <div class="auth-panel__logo">Macmillan <span>Library</span></div>
      <p class="auth-panel__quote">"A reader lives a thousand lives before he dies. The man who never reads lives only one."</p>
      <p class="auth-panel__attr">— George R.R. Martin</p>
    </div>
  </div>
  <div class="auth-form-panel">
    <div style="max-width:420px;width:100%;">
      <div class="auth-form-panel__logo"><a href="index.php" style="color:inherit;">Macmillan <span>Library</span></a></div>
      <h2 style="margin-bottom:0.4rem;">Welcome back</h2>
      <p style="color:var(--muted);font-size:0.88rem;margin-bottom:2rem;">Sign in to your account to continue reading.</p>
      <?php if($error): ?><div class="alert alert-danger mb-3"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Your password" required>
        </div>
        <button name="login" type="submit" class="btn btn-gold w-full" style="justify-content:center;margin-top:0.5rem;">Sign In</button>
      </form>
      <p style="margin-top:1.75rem;font-size:0.85rem;color:var(--muted);">
        Don't have an account? <a href="register.php" style="color:var(--ink);font-weight:600;">Register free</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
