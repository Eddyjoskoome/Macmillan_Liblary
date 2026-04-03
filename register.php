<?php
include("config/db.php"); $success=''; $error='';
if(isset($_POST['register'])){
  $name=$conn->real_escape_string(trim($_POST['name']));
  $email=$conn->real_escape_string(trim($_POST['email']));
  $pass=$conn->real_escape_string($_POST['password']);
  if($conn->query("SELECT id FROM users WHERE email='$email'")->num_rows>0){
    $error='An account with this email already exists.';
  } else {
    $conn->query("INSERT INTO users(full_name,email,password,role) VALUES('$name','$email','$pass','student')");
    $success='Account created. <a href="login.php">Sign in now</a>';
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — Macmillan Library</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="auth-layout">
  <div class="auth-panel">
    <div class="auth-panel__bg"></div>
    <div class="auth-panel__overlay"></div>
    <div class="auth-panel__content">
      <div class="auth-panel__logo">Macmillan <span>Library</span></div>
      <p class="auth-panel__quote">"The only thing that you absolutely have to know is the location of the library."</p>
      <p class="auth-panel__attr">— Albert Einstein</p>
    </div>
  </div>
  <div class="auth-form-panel">
    <div style="max-width:420px;width:100%;">
      <div class="auth-form-panel__logo"><a href="index.php" style="color:inherit;">Macmillan <span>Library</span></a></div>
      <h2 style="margin-bottom:0.4rem;">Create your account</h2>
      <p style="color:var(--muted);font-size:0.88rem;margin-bottom:2rem;">Join thousands of readers across Nairobi. Free forever.</p>
      <?php if($error):   ?><div class="alert alert-danger mb-3"><?= $error ?></div><?php endif; ?>
      <?php if($success): ?><div class="alert alert-success mb-3"><?= $success ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" placeholder="Jane Doe" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="At least 8 characters" required minlength="8">
        </div>
        <button name="register" type="submit" class="btn btn-gold w-full" style="justify-content:center;margin-top:0.5rem;">Create Account</button>
      </form>
      <p style="margin-top:1.75rem;font-size:0.85rem;color:var(--muted);">
        Already have an account? <a href="login.php" style="color:var(--ink);font-weight:600;">Sign in</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
