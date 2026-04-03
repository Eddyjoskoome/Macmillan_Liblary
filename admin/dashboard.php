<?php
session_start(); include("../config/db.php");
if(!isset($_SESSION['role'])||$_SESSION['role']!=='admin'){ header("Location: ../login.php"); exit; }

$books  =$conn->query("SELECT COUNT(*) as t FROM books")->fetch_assoc()['t'];
$users  =$conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
$borrows=$conn->query("SELECT COUNT(*) as t FROM borrowings")->fetch_assoc()['t'];
$active =$conn->query("SELECT COUNT(*) as t FROM borrowings WHERE status='borrowed' OR status=''")->fetch_assoc()['t'];
$paid   =$conn->query("SELECT SUM(amount) as t FROM payments WHERE status='paid'")->fetch_assoc()['t']??0;
$unpaid =$conn->query("SELECT SUM(amount) as t FROM payments WHERE status='not paid'")->fetch_assoc()['t']??0;
$online =$conn->query("SELECT COUNT(*) as t FROM books WHERE type='online'")->fetch_assoc()['t'];
$phys   =$conn->query("SELECT COUNT(*) as t FROM books WHERE type='physical'")->fetch_assoc()['t'];

$recent=$conn->query("SELECT users.full_name,books.title,borrowings.borrow_date,borrowings.status,borrowings.id FROM borrowings JOIN users ON borrowings.user_id=users.id JOIN books ON borrowings.book_id=books.id ORDER BY borrowings.id DESC LIMIT 7");
$new_books=$conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 5");
$all_users=$conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 6");

$cat_res=$conn->query("SELECT TRIM(category) as cat,COUNT(*) as c FROM books WHERE category!='' GROUP BY TRIM(category) ORDER BY c DESC");
$cats=[]; $counts=[];
while($r=$cat_res->fetch_assoc()){ if($r['cat']){ $cats[]=$r['cat']; $counts[]=$r['c']; } }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard — Macmillan Library</title>
<link rel="stylesheet" href="../style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="admin-shell">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar__brand">Macmillan <span>Library</span></div>
    <div class="sidebar__section-label">Overview</div>
    <ul class="sidebar__nav">
      <li><a href="dashboard.php" class="active">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
      </a></li>
    </ul>
    <div class="sidebar__section-label">Catalogue</div>
    <ul class="sidebar__nav">
      <li><a href="../books.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        All Books
      </a></li>
      <li><a href="../add_book.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
        Add Book
      </a></li>
    </ul>
    <div class="sidebar__section-label">Management</div>
    <ul class="sidebar__nav">
      <li><a href="../branches.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Branches
      </a></li>
      <li><a href="payments.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        Payments
      </a></li>
      <li><a href="users.php">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        Members
      </a></li>
    </ul>
    <div class="sidebar__bottom">
      <ul class="sidebar__nav">
        <li><a href="../index.php">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 8 8 12 12 16"/><line x1="16" y1="12" x2="8" y2="12"/></svg>
          View Site
        </a></li>
        <li><a href="../logout.php">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Sign Out
        </a></li>
      </ul>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-topbar__title"><h2>Dashboard</h2></div>
        <div class="admin-topbar__meta"><?= date('l, d F Y') ?> &nbsp;·&nbsp; Signed in as <?= htmlspecialchars($_SESSION['name']??'Admin') ?></div>
      </div>
      <a href="../add_book.php" class="btn btn-gold">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Book
      </a>
    </div>

    <!-- TOP STATS -->
    <div class="stat-cards mb-4">
      <div class="stat-card">
        <div class="stat-card__bar stat-card__bar--gold"></div>
        <div class="stat-card__label">Total Books</div>
        <div class="stat-card__num"><?= $books ?></div>
        <div class="stat-card__sub"><?= $online ?> online · <?= $phys ?> physical</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__bar stat-card__bar--sage"></div>
        <div class="stat-card__label">Registered Members</div>
        <div class="stat-card__num"><?= $users ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-card__bar stat-card__bar--ink"></div>
        <div class="stat-card__label">Active Loans</div>
        <div class="stat-card__num"><?= $active ?></div>
        <div class="stat-card__sub"><?= $borrows ?> total borrowings</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__bar stat-card__bar--rust"></div>
        <div class="stat-card__label">Revenue Pending</div>
        <div class="stat-card__num" style="font-size:1.6rem;">KES <?= number_format($unpaid,0) ?></div>
        <div class="stat-card__sub">KES <?= number_format($paid,0) ?> collected</div>
      </div>
    </div>

    <!-- CHARTS + RECENT BOOKS -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
      <div class="card">
        <div class="card__header"><h4 style="margin:0;">Books by Category</h4></div>
        <div class="card__body"><canvas id="catChart" height="220"></canvas></div>
      </div>
      <div class="card">
        <div class="card__header">
          <h4 style="margin:0;">Recently Added</h4>
          <a href="../add_book.php" style="font-size:0.78rem;color:var(--gold);">+ Add book</a>
        </div>
        <div class="card__body" style="padding:0;">
          <?php while($b=$new_books->fetch_assoc()): ?>
          <div style="display:flex;align-items:center;gap:0.85rem;padding:0.85rem 1.25rem;border-bottom:1px solid var(--border);">
            <?php if($b['image']): ?>
              <img src="../images/<?= htmlspecialchars($b['image']) ?>" style="width:32px;height:42px;object-fit:cover;border-radius:3px;flex-shrink:0;" onerror="this.style.display='none'">
            <?php endif; ?>
            <div style="flex:1;min-width:0;">
              <div style="font-size:0.84rem;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($b['title']) ?></div>
              <div style="font-size:0.73rem;color:var(--muted);"><?= htmlspecialchars($b['author']) ?></div>
            </div>
            <div style="display:flex;gap:0.4rem;flex-shrink:0;">
              <a href="../edit_book.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <!-- RECENT BORROWINGS + MEMBERS -->
    <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:1.5rem;">
      <div class="card">
        <div class="card__header">
          <h4 style="margin:0;">Recent Borrowings</h4>
          <a href="../branches.php" style="font-size:0.78rem;color:var(--gold);">View all</a>
        </div>
        <div class="tbl-wrap" style="border:none;border-radius:0;">
          <table class="tbl">
            <thead><tr><th>Member</th><th>Book</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php while($r=$recent->fetch_assoc()): ?>
            <tr>
              <td style="font-size:0.84rem;"><?= htmlspecialchars($r['full_name']?:'Unknown') ?></td>
              <td style="font-size:0.82rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($r['title']) ?></td>
              <td class="mono" style="font-size:0.74rem;"><?= date('d M',strtotime($r['borrow_date'])) ?></td>
              <td><span class="badge badge-<?= $r['status']==='returned'?'returned':'borrowed' ?>"><?= $r['status']?:'borrowed' ?></span></td>
              <td>
                <?php if($r['status']!=='returned'): ?>
                  <a href="../mark_returned.php?id=<?= $r['id'] ?>&ref=admin" class="btn btn-outline btn-sm">Return</a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card__header">
          <h4 style="margin:0;">Members</h4>
          <a href="users.php" style="font-size:0.78rem;color:var(--gold);">View all</a>
        </div>
        <div style="padding:0;">
          <?php while($u=$all_users->fetch_assoc()): ?>
          <div style="display:flex;align-items:center;gap:0.75rem;padding:0.85rem 1.25rem;border-bottom:1px solid var(--border);">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);flex-shrink:0;">
              <?= strtoupper(substr($u['full_name']??'?',0,1)) ?>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:0.83rem;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($u['full_name']?:'Unnamed') ?></div>
              <div style="font-size:0.7rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($u['email']) ?></div>
            </div>
            <span class="badge badge-<?= $u['role']==='admin'?'overdue':'physical' ?>"><?= $u['role'] ?></span>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
new Chart(document.getElementById('catChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($cats) ?>,
    datasets:[{ data:<?= json_encode($counts) ?>,
      backgroundColor:['#c9a96e','#4a5e50','#913d2a','#2e2b25','#d4cdc1','#8a6f42','#7a7265'],
      borderWidth:0, hoverOffset:8
    }]
  },
  options:{
    cutout:'70%',
    plugins:{
      legend:{ position:'bottom', labels:{ font:{family:"'Outfit',sans-serif",size:11}, padding:14, boxWidth:10 } }
    }
  }
});
</script>
</body>
</html>
