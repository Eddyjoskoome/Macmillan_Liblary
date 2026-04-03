<?php
session_start();
include("config/db.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = $_SESSION['user_id'];

$history = $conn->query("
    SELECT b.title, b.author, b.image, b.type, b.id as book_id,
           bw.id, bw.borrow_date, bw.return_date, bw.status
    FROM borrowings bw
    JOIN books b ON bw.book_id = b.id
    WHERE bw.user_id = $uid
    ORDER BY bw.id DESC
");

$owed     = $conn->query("SELECT SUM(amount) as t FROM payments WHERE user_id=$uid AND status='not paid'")->fetch_assoc()['t'] ?? 0;
$active   = $conn->query("SELECT COUNT(*) as c FROM borrowings WHERE user_id=$uid AND status='borrowed'")->fetch_assoc()['c'];
$returned = $conn->query("SELECT COUNT(*) as c FROM borrowings WHERE user_id=$uid AND status='returned'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Books — Macmillan Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<div class="page-hdr">
    <div class="container">
        <div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Account</div>
        <h2>My Books</h2>
        <p>Hello, <?= htmlspecialchars($_SESSION['name'] ?? 'Reader') ?>. Here is your borrowing history.</p>
    </div>
</div>

<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">

    <?php if (isset($_GET['borrowed'])): ?>
        <div class="alert alert-success mb-4">
            Book borrowed successfully. Please visit any branch to collect it. Return within 7 days to avoid a daily fine of KES 20.
        </div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stat-cards mb-4">
        <div class="stat-card">
            <div class="stat-card__bar stat-card__bar--gold"></div>
            <div class="stat-card__label">Total Borrowed</div>
            <div class="stat-card__num"><?= $history->num_rows ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__bar stat-card__bar--rust"></div>
            <div class="stat-card__label">Active Loans</div>
            <div class="stat-card__num"><?= $active ?></div>
            <div class="stat-card__sub">Visit any branch to return</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__bar stat-card__bar--sage"></div>
            <div class="stat-card__label">Returned</div>
            <div class="stat-card__num"><?= $returned ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__bar stat-card__bar--ink"></div>
            <div class="stat-card__label">Balance Due</div>
            <div class="stat-card__num" style="font-size:1.8rem;color:<?= $owed > 0 ? 'var(--rust)' : 'var(--sage)' ?>;">
                KES <?= number_format($owed, 0) ?>
            </div>
        </div>
    </div>

    <!-- HOW TO RETURN BANNER -->
    <?php if ($active > 0): ?>
    <div style="background:var(--cream);border:1px solid var(--border);border-left:3px solid var(--gold);border-radius:var(--r-lg);padding:1.25rem 1.5rem;margin-bottom:2rem;display:flex;align-items:flex-start;gap:1rem;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--gold);flex-shrink:0;margin-top:0.1rem;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <div style="font-weight:600;font-size:0.88rem;margin-bottom:0.25rem;">How to return a physical book</div>
            <p style="font-size:0.83rem;color:var(--muted);line-height:1.6;margin:0;">
                Bring the book to any Macmillan Library branch. The librarian will mark it as returned and clear your record.
                You cannot self-return — a staff member must confirm receipt.
            </p>
        </div>
    </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Fine</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($history->num_rows === 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:3rem;color:var(--muted);">
                        No books borrowed yet. <a href="books.php" style="color:var(--gold);">Browse the catalogue</a>
                    </td>
                </tr>
                <?php endif; ?>

                <?php while ($row = $history->fetch_assoc()):
                    $due_ts    = strtotime($row['borrow_date']) + (7 * 86400);
                    $days_late = max(0, floor((time() - $due_ts) / 86400));
                    $fine      = $days_late * 20;
                    $due_date  = date('d M Y', $due_ts);
                    $overdue   = ($days_late > 0 && $row['status'] !== 'returned');
                    $is_active = ($row['status'] === 'borrowed' || $row['status'] === '');
                ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.85rem;">
                            <?php if ($row['image']): ?>
                                <img src="images/<?= htmlspecialchars($row['image']) ?>"
                                     style="width:34px;height:46px;object-fit:cover;border-radius:3px;flex-shrink:0;border:1px solid var(--border);"
                                     onerror="this.style.display='none'">
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:500;font-size:0.88rem;"><?= htmlspecialchars($row['title']) ?></div>
                                <div style="font-size:0.75rem;color:var(--muted);"><?= htmlspecialchars($row['author']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="mono" style="font-size:0.78rem;"><?= date('d M Y', strtotime($row['borrow_date'])) ?></td>
                    <td class="mono" style="font-size:0.78rem;color:<?= $overdue ? 'var(--rust)' : 'inherit' ?>;">
                        <?= $due_date ?>
                        <?php if ($overdue): ?>
                            <br><span style="font-size:0.68rem;"><?= $days_late ?> day<?= $days_late !== 1 ? 's' : '' ?> overdue</span>
                        <?php endif; ?>
                    </td>
                    <td class="mono" style="font-size:0.82rem;color:<?= $fine > 0 ? 'var(--rust)' : 'var(--muted)' ?>;">
                        KES <?= number_format($fine, 0) ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'returned'): ?>
                            <span class="badge badge-returned">Returned</span>
                        <?php elseif ($overdue): ?>
                            <span class="badge badge-overdue">Overdue</span>
                        <?php else: ?>
                            <span class="badge badge-borrowed">Borrowed</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['type'] === 'online'): ?>
                            <!-- Online books: student can read directly -->
                            <a href="read_book.php?id=<?= $row['book_id'] ?>" class="btn btn-gold btn-sm">Read</a>
                        <?php elseif ($row['status'] === 'returned'): ?>
                            <!-- Already returned — no action needed -->
                            <span class="mono" style="font-size:0.72rem;color:var(--muted);">Returned</span>
                        <?php else: ?>
                            <!-- Physical book not yet returned — student cannot self-return -->
                            <span style="font-size:0.75rem;color:var(--muted);font-style:italic;">Return at branch</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- BALANCE CARD -->
    <?php if ($owed > 0): ?>
    <div class="card mt-4">
        <div class="card__header">
            <h4 style="margin:0;color:var(--rust);">Outstanding Balance</h4>
            <span class="badge badge-unpaid">Unpaid</span>
        </div>
        <div class="card__body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.5rem;">
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;color:var(--ink);">
                    KES <?= number_format($owed, 0) ?>
                </div>
                <p style="color:var(--muted);font-size:0.85rem;margin-top:0.25rem;">
                    Pay to keep your borrowing privileges active.
                </p>
            </div>
            <a href="pay.php" class="btn btn-gold">View Payment Instructions</a>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top:2rem;text-align:center;">
        <a href="books.php" class="btn btn-dark">Browse More Books</a>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
