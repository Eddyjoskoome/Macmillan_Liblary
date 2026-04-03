<?php $d = str_contains($_SERVER['PHP_SELF'],'/admin/') ? '../' : ''; ?>
<footer class="footer">
  <div class="container">
    <div class="footer__grid">
      <div>
        <div class="footer__brand">Macmillan <span>Library</span></div>
        <p class="footer__desc">
          A digital and physical library serving readers across Nairobi. Borrow, read online,
          and discover titles spanning every genre and discipline.
        </p>
        <div class="footer__social">
          <a href="https://wa.me/254707093765" target="_blank">WA</a>
          <a href="https://instagram.com/" target="_blank">IG</a>
          <a href="mailto:nicolemaingi6@gmail.com">EM</a>
        </div>
      </div>
      <div class="footer__col">
        <div class="footer__col-label">Navigate</div>
        <ul>
          <li><a href="<?=$d?>index.php">Home</a></li>
          <li><a href="<?=$d?>books.php">Catalogue</a></li>
          <li><a href="<?=$d?>books.php?category=Novel">Fiction</a></li>
          <li><a href="<?=$d?>books.php?category=Academic">Academic</a></li>
          <li><a href="<?=$d?>books.php?category=Story+Book">Children</a></li>
          <li><a href="<?=$d?>branches.php">Branches</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <div class="footer__col-label">Account</div>
        <ul>
          <li><a href="<?=$d?>register.php">Register</a></li>
          <li><a href="<?=$d?>login.php">Sign In</a></li>
          <li><a href="<?=$d?>history.php">My Books</a></li>
          <li><a href="<?=$d?>pay.php">Payments</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <div class="footer__col-label">Contact</div>
        <ul>
          <li><a href="mailto:nicolemaingi6@gmail.com">nicolemaingi6@gmail.com</a></li>
          <li><a href="https://wa.me/254707093765">+254 707 093 765</a></li>
          <li><a href="https://instagram.com/" target="_blank">Instagram</a></li>
        </ul>
        <div style="margin-top:1.5rem;font-family:'DM Mono',monospace;font-size:0.6rem;letter-spacing:0.18em;text-transform:uppercase;color:rgba(255,255,255,0.2);">
          Nairobi, Kenya
        </div>
      </div>
    </div>
    <div class="footer__bottom">
      <span>© 2026 Macmillan Library System</span>
      <span>Built for readers &nbsp;·&nbsp; <a href="<?=$d?>books.php">Browse the catalogue</a></span>
    </div>
  </div>
</footer>
