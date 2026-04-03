<?php
session_start(); include("../config/db.php");
if(!isset($_SESSION['role'])||$_SESSION['role']!=='admin'){ header("Location: ../login.php"); exit; }
if(isset($_GET['mark_paid']))  { $conn->query("UPDATE payments SET status='paid' WHERE id=".intval($_GET['mark_paid'])); header("Location: payments.php?done=1"); exit; }
if(isset($_GET['mark_unpaid'])){ $conn->query("UPDATE payments SET status='not paid' WHERE id=".intval($_GET['mark_unpaid'])); header("Location: payments.php"); exit; }

$f=$_GET['filter']??'all';
$where = $f==='paid'?"WHERE payments.status='paid'":($f==='unpaid'?"WHERE payments.status='not paid'":'');
$rows=$conn->query("SELECT payments.*,users.full_name,users.email FROM payments LEFT JOIN users ON payments.user_id=users.id $where ORDER BY payments.id DESC");
$total_paid  =$conn->query("SELECT SUM(amount) as t FROM payments WHERE status='paid'")->fetch_assoc()['t']??0;
$total_unpaid=$conn->query("SELECT SUM(amount) as t FROM payments WHERE status='not paid'")->fetch_assoc()['t']??0;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payments — Macmillan Library Admin</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="sidebar__brand">Macmillan <span>Library</span></div>
    <div class="sidebar__section-label">Overview</div>
    <ul class="sidebar__nav"><li><a href="dashboard.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>Dashboard</a></li></ul>
    <div class="sidebar__section-label">Catalogue</div>
    <ul class="sidebar__nav"><li><a href="../books.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>All Books</a></li><li><a href="../add_book.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>Add Book</a></li></ul>
    <div class="sidebar__section-label">Management</div>
    <ul class="sidebar__nav"><li><a href="../branches.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Branches</a></li><li><a href="payments.php" class="active"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments</a></li><li><a href="users.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Members</a></li></ul>
    <div class="sidebar__bottom"><ul class="sidebar__nav"><li><a href="../index.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 8 8 12 12 16"/><line x1="16" y1="12" x2="8" y2="12"/></svg>View Site</a></li><li><a href="../logout.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Sign Out</a></li></ul></div>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar"><div><h2>Payments</h2><div class="admin-topbar__meta">Track all member payments</div></div></div>
    <?php if(isset($_GET['done'])): ?><div class="alert alert-success mb-4">Payment updated.</div><?php endif; ?>
    <div class="stat-cards mb-4">
      <div class="stat-card"><div class="stat-card__bar stat-card__bar--sage"></div><div class="stat-card__label">Total Collected</div><div class="stat-card__num" style="color:var(--sage);font-size:1.8rem;">KES <?= number_format($total_paid,0) ?></div></div>
      <div class="stat-card"><div class="stat-card__bar stat-card__bar--rust"></div><div class="stat-card__label">Outstanding</div><div class="stat-card__num" style="color:var(--rust);font-size:1.8rem;">KES <?= number_format($total_unpaid,0) ?></div></div>
    </div>
    <div style="display:flex;gap:0.5rem;margin-bottom:1.5rem;">
      <a href="payments.php" class="cat-pill <?= $f==='all'?'active':'' ?>">All</a>
      <a href="payments.php?filter=paid" class="cat-pill <?= $f==='paid'?'active':'' ?>">Paid</a>
      <a href="payments.php?filter=unpaid" class="cat-pill <?= $f==='unpaid'?'active':'' ?>">Unpaid</a>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>#</th><th>Member</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if($rows->num_rows===0): ?><tr><td colspan="7" style="text-align:center;padding:2.5rem;color:var(--muted);">No records found.</td></tr><?php endif; ?>
        <?php while($r=$rows->fetch_assoc()): ?>
        <tr>
          <td class="mono" style="font-size:0.72rem;color:var(--muted);">#<?= $r['id'] ?></td>
          <td><div style="font-size:0.85rem;font-weight:500;"><?= htmlspecialchars($r['full_name']??'Unknown') ?></div><div style="font-size:0.73rem;color:var(--muted);"><?= htmlspecialchars($r['email']??'') ?></div></td>
          <td class="mono" style="font-size:0.84rem;"><?= $r['amount']?'KES '.number_format($r['amount'],0):'—' ?></td>
          <td style="font-size:0.83rem;"><?= htmlspecialchars($r['payment_method']??'—') ?></td>
          <td class="mono" style="font-size:0.75rem;"><?= date('d M Y',strtotime($r['payment_date'])) ?></td>
          <td><span class="badge badge-<?= $r['status']==='paid'?'paid':'unpaid' ?>"><?= $r['status'] ?></span></td>
          <td>
            <?php if($r['status']!=='paid'): ?><a href="?mark_paid=<?= $r['id'] ?>" class="btn btn-gold btn-sm">Mark Paid</a>
            <?php else: ?><a href="?mark_unpaid=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Reverse</a><?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>
