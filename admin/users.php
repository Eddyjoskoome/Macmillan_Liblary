<?php
session_start(); include("../config/db.php");
if(!isset($_SESSION['role'])||$_SESSION['role']!=='admin'){ header("Location: ../login.php"); exit; }
if(isset($_GET['delete']) && intval($_GET['delete'])!=1){
  $conn->query("DELETE FROM borrowings WHERE user_id=".intval($_GET['delete']));
  $conn->query("DELETE FROM payments WHERE user_id=".intval($_GET['delete']));
  $conn->query("DELETE FROM users WHERE id=".intval($_GET['delete'])." AND id!=1");
  header("Location: users.php?done=1"); exit;
}
$users=$conn->query("SELECT users.*, COUNT(borrowings.id) as borrow_count FROM users LEFT JOIN borrowings ON users.id=borrowings.user_id GROUP BY users.id ORDER BY users.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Members — Macmillan Library Admin</title>
<link rel="stylesheet" href="../style.css"></head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="sidebar__brand">Macmillan <span>Library</span></div>
    <div class="sidebar__section-label">Overview</div>
    <ul class="sidebar__nav"><li><a href="dashboard.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>Dashboard</a></li></ul>
    <div class="sidebar__section-label">Catalogue</div>
    <ul class="sidebar__nav"><li><a href="../books.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>All Books</a></li><li><a href="../add_book.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>Add Book</a></li></ul>
    <div class="sidebar__section-label">Management</div>
    <ul class="sidebar__nav"><li><a href="../branches.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Branches</a></li><li><a href="payments.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments</a></li><li><a href="users.php" class="active"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>Members</a></li></ul>
    <div class="sidebar__bottom"><ul class="sidebar__nav"><li><a href="../index.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 8 8 12 12 16"/><line x1="16" y1="12" x2="8" y2="12"/></svg>View Site</a></li><li><a href="../logout.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Sign Out</a></li></ul></div>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <div><h2>Members</h2><div class="admin-topbar__meta">All registered users</div></div>
    </div>
    <?php if(isset($_GET['done'])): ?><div class="alert alert-success mb-4">User removed successfully.</div><?php endif; ?>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Member</th><th>Email</th><th>Role</th><th>Borrowings</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
        <?php while($u=$users->fetch_assoc()): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:0.75rem;">
              <div style="width:34px;height:34px;border-radius:50%;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:1.1rem;color:var(--muted);flex-shrink:0;"><?= strtoupper(substr($u['full_name']??'?',0,1)) ?></div>
              <span style="font-weight:500;"><?= htmlspecialchars($u['full_name']?:'Unnamed') ?></span>
            </div>
          </td>
          <td style="font-size:0.84rem;"><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge badge-<?= $u['role']==='admin'?'overdue':'physical' ?>"><?= $u['role'] ?></span></td>
          <td class="mono" style="font-size:0.82rem;"><?= $u['borrow_count'] ?></td>
          <td class="mono" style="font-size:0.78rem;"><?= date('d M Y',strtotime($u['created_at'])) ?></td>
          <td>
            <?php if($u['id']!=1): ?>
              <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove this member and all their data?')">Remove</a>
            <?php else: ?>
              <span class="mono" style="font-size:0.7rem;color:var(--muted);">Super admin</span>
            <?php endif; ?>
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
