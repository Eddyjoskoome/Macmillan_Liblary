<?php
session_start();
include("config/db.php");

// Only admins see branch management. Regular users just see location info.
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$branches = $conn->query("SELECT * FROM branches ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Branches — Macmillan Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<div class="page-hdr">
    <div class="container">
        <div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Locations</div>
        <h2>Our Branches</h2>
        <p>7 locations across Nairobi. Borrow and return physical books at any branch.</p>
    </div>
</div>

<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">

    <?php if (!$is_admin): ?>
    <!-- PUBLIC VIEW — branch info cards only -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5rem;margin-bottom:3.5rem;">
        <?php
        $branch_info = [
            'Kilimani'        => ['Mon–Sat 8am–7pm', 'Kilimani, Nairobi'],
            'Kileshwa'        => ['Mon–Sat 8am–7pm', 'Kileshwa, Nairobi'],
            'Buruburu'        => ['Mon–Sat 8am–6pm', 'Buruburu, Nairobi'],
            'Ngong Road'      => ['Mon–Sat 8am–7pm', 'Ngong Road, Nairobi'],
            'Kiambu'          => ['Mon–Fri 8am–5pm', 'Kiambu Town'],
            'Main Branch'     => ['Mon–Sun 7am–9pm', 'CBD, Nairobi'],
            'Westlands Branch'=> ['Mon–Sat 8am–8pm', 'Westlands, Nairobi'],
        ];
        $branches_pub = $conn->query("SELECT * FROM branches ORDER BY id");
        while ($b = $branches_pub->fetch_assoc()):
            $info  = $branch_info[$b['branch_name']] ?? ['Mon–Sat 8am–6pm', 'Nairobi'];
            $bcount = $conn->query("SELECT COUNT(*) as c FROM books WHERE branch_id={$b['id']}")->fetch_assoc()['c'];
        ?>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r-lg);padding:1.75rem;transition:all 0.2s;"
             onmouseover="this.style.borderColor='var(--gold)';this.style.boxShadow='var(--shadow)'"
             onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:0.5rem;margin-bottom:1rem;">
                <h4 style="margin:0;font-size:1.1rem;"><?= htmlspecialchars($b['branch_name']) ?></h4>
                <span class="badge badge-physical" style="flex-shrink:0;"><?= $bcount ?> titles</span>
            </div>
            <div style="font-size:0.82rem;color:var(--muted);line-height:1.8;">
                <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.25rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?= $info[0] ?>
                </div>
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= $info[1] ?>
                </div>
            </div>
            <div style="border-top:1px solid var(--border);margin-top:1.25rem;padding-top:1.25rem;">
                <a href="books.php" class="btn btn-outline btn-sm">Browse Books</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div style="background:var(--cream);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.5rem;display:flex;align-items:flex-start;gap:1rem;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--gold);flex-shrink:0;margin-top:0.1rem;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <div style="font-weight:600;font-size:0.88rem;margin-bottom:0.35rem;">Returning a book</div>
            <p style="font-size:0.83rem;color:var(--muted);line-height:1.6;margin:0;">
                Walk into any branch with your physical book. Show your account email to the librarian.
                They will scan and mark it returned — you cannot self-return online.
                Books are due 7 days from borrow date. Late returns incur KES 20 per day.
            </p>
        </div>
    </div>

    <?php else: ?>
    <!-- ADMIN VIEW — full borrowing management per branch -->

    <div class="alert alert-info mb-4" style="background:#f0f4ff;border-color:#6366f1;color:#3730a3;">
        <strong>Admin view.</strong> You can mark books as returned and payments as paid from each branch below.
    </div>

    <?php
    $branches_admin = $conn->query("SELECT * FROM branches ORDER BY id");
    while ($b = $branches_admin->fetch_assoc()):
        $bid    = $b['id'];
        $bcount = $conn->query("SELECT COUNT(*) as c FROM books WHERE branch_id=$bid")->fetch_assoc()['c'];
        $borrow = $conn->query("
            SELECT bw.id as bid, u.full_name, u.email, bo.title, bo.type,
                   bw.status, bw.borrow_date, bw.return_date,
                   IFNULL(p.status, 'not paid') AS pay_status
            FROM borrowings bw
            JOIN users u   ON bw.user_id  = u.id
            JOIN books bo  ON bw.book_id  = bo.id
            LEFT JOIN payments p ON p.borrowing_id = bw.id
            WHERE bo.branch_id = $bid
            ORDER BY bw.id DESC
        ");
        $pending = $conn->query("SELECT COUNT(*) as c FROM borrowings bw JOIN books bo ON bw.book_id=bo.id WHERE bo.branch_id=$bid AND bw.status='borrowed'")->fetch_assoc()['c'];
    ?>
    <div class="branch-card">
        <div class="branch-card__hdr">
            <div>
                <div class="branch-card__name"><?= htmlspecialchars($b['branch_name']) ?></div>
                <div class="branch-card__meta">
                    <?= $bcount ?> title<?= $bcount !== 1 ? 's' : '' ?> &nbsp;·&nbsp;
                    <?= $borrow->num_rows ?> borrowing<?= $borrow->num_rows !== 1 ? 's' : '' ?> &nbsp;·&nbsp;
                    <span style="color:<?= $pending > 0 ? '#f59e0b' : 'rgba(255,255,255,0.3)' ?>;">
                        <?= $pending ?> pending return<?= $pending !== 1 ? 's' : '' ?>
                    </span>
                </div>
            </div>
            <a href="books.php" class="btn btn-ghost btn-sm">Browse Books</a>
        </div>

        <div class="branch-card__body">
            <?php if ($borrow->num_rows > 0): ?>
            <div class="tbl-wrap" style="border:none;border-radius:0;">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Borrowed</th>
                            <th>Fine</th>
                            <th>Return Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($r = $borrow->fetch_assoc()):
                        $days = floor((time() - strtotime($r['borrow_date'])) / 86400);
                        $fine = max(0, ($days - 7)) * 20;
                    ?>
                    <tr>
                        <td>
                            <div style="font-size:0.84rem;font-weight:500;"><?= htmlspecialchars($r['full_name'] ?: 'Unknown') ?></div>
                            <div style="font-size:0.72rem;color:var(--muted);"><?= htmlspecialchars($r['email']) ?></div>
                        </td>
                        <td style="font-size:0.84rem;">
                            <?= htmlspecialchars($r['title']) ?>
                            <span class="badge badge-<?= $r['type'] === 'online' ? 'online' : 'physical' ?>" style="margin-left:0.35rem;"><?= $r['type'] ?></span>
                        </td>
                        <td class="mono" style="font-size:0.76rem;"><?= date('d M Y', strtotime($r['borrow_date'])) ?></td>
                        <td class="mono" style="font-size:0.8rem;color:<?= $fine > 0 ? 'var(--rust)' : 'var(--muted)' ?>;">
                            KES <?= number_format($fine, 0) ?>
                        </td>
                        <td>
                            <?php if ($r['status'] === 'returned'): ?>
                                <span class="badge badge-returned">Returned</span>
                            <?php else: ?>
                                <a href="mark_returned.php?id=<?= $r['bid'] ?>" class="btn btn-sage btn-sm">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    Mark Returned
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($r['pay_status'] === 'paid'): ?>
                                <span class="badge badge-paid">Paid</span>
                            <?php else: ?>
                                <a href="mark_paid.php?id=<?= $r['bid'] ?>" class="btn btn-gold btn-sm">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    Mark Paid
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p style="color:var(--muted);font-size:0.88rem;padding:0.5rem 0;">No borrowings recorded at this branch yet.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>

</div>

<?php include("footer.php"); ?>
</body>
</html>
