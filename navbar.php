<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<nav class="nav">
  <div class="nav__inner">
    <a class="nav__brand" href="<?= str_contains($_SERVER['PHP_SELF'],'/admin/')? '../' : '' ?>index.php">
      Macmillan <span>Library</span>
    </a>

    <ul class="nav__links" id="navLinks">
      <?php $p = basename($_SERVER['PHP_SELF']); $d = str_contains($_SERVER['PHP_SELF'],'/admin/') ? '../' : ''; ?>
      <li><a href="<?=$d?>index.php"   class="<?=$p==='index.php'?'active':''?>">Home</a></li>
      <li><a href="<?=$d?>books.php"   class="<?=$p==='books.php'?'active':''?>">Catalogue</a></li>
      <li><a href="<?=$d?>branches.php"class="<?=$p==='branches.php'?'active':''?>">Branches</a></li>
      <?php if(isset($_SESSION['user_id'])): ?>
      <li><a href="<?=$d?>history.php" class="<?=$p==='history.php'?'active':''?>">My Books</a></li>
      <?php endif; ?>
    </ul>

    <div class="nav__actions">
      <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="<?=$d?>register.php" class="btn btn-ghost btn-sm">Register</a>
        <a href="<?=$d?>login.php"    class="btn btn-gold btn-sm">Sign In</a>
      <?php else: ?>
        <?php if(isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
          <a href="<?=$d?>add_book.php"          class="btn btn-ghost btn-sm">+ Add Book</a>
          <a href="<?=$d?>admin/dashboard.php"   class="btn btn-gold btn-sm">Admin Panel</a>
        <?php endif; ?>
        <a href="<?=$d?>logout.php" class="btn btn-ghost btn-sm">Sign Out</a>
      <?php endif; ?>
      <button class="nav__burger" onclick="document.getElementById('navLinks').classList.toggle('open')" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
