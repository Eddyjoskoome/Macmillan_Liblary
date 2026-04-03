<?php
session_start();
include("config/db.php");

$search   = isset($_GET['search'])   ? trim($conn->real_escape_string($_GET['search']))   : '';
$category = isset($_GET['category']) ? trim($conn->real_escape_string($_GET['category'])) : '';
$type_f   = isset($_GET['type'])     ? trim($_GET['type'])     : '';
$sort     = isset($_GET['sort'])     ? trim($_GET['sort'])     : 'newest';

$where = "WHERE 1=1";
if($search)   $where .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%' OR year LIKE '%$search%' OR isbn LIKE '%$search%')";
if($category) $where .= " AND TRIM(category) LIKE '%$category%'";
if($type_f && in_array($type_f,['physical','online'])) $where .= " AND type='$type_f'";

$order = match($sort) {
  'title'  => 'ORDER BY title ASC',
  'author' => 'ORDER BY author ASC',
  'year'   => 'ORDER BY year DESC',
  default  => 'ORDER BY id DESC',
};

$books = $conn->query("SELECT * FROM books $where $order");
$all_cats = $conn->query("SELECT DISTINCT TRIM(category) as cat FROM books WHERE category!='' ORDER BY cat");
$is_admin = isset($_SESSION['role']) && $_SESSION['role']==='admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catalogue — Macmillan Library</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<div class="page-hdr">
  <div class="container">
    <div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Our Collection</div>
    <h2>Library Catalogue</h2>
    <p>Browse and search our full collection of physical and digital titles.</p>
  </div>
</div>

<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">

  <!-- SEARCH + SORT ROW -->
  <form method="GET" id="filterForm">
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-bottom:1.5rem;align-items:center;">
      <div class="search-input-wrap" style="flex:1;min-width:220px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="search" class="search-input" placeholder="Search titles, authors, categories..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <select name="type" class="form-control" style="width:auto;min-width:140px;" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="physical" <?= $type_f==='physical'?'selected':'' ?>>Physical</option>
        <option value="online"   <?= $type_f==='online'?'selected':'' ?>>Online</option>
      </select>
      <select name="sort" class="form-control" style="width:auto;min-width:140px;" onchange="this.form.submit()">
        <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option>
        <option value="title"  <?= $sort==='title'?'selected':'' ?>>A–Z Title</option>
        <option value="author" <?= $sort==='author'?'selected':'' ?>>A–Z Author</option>
        <option value="year"   <?= $sort==='year'?'selected':'' ?>>Year</option>
      </select>
      <button type="submit" class="btn btn-gold">Search</button>
      <?php if($search||$category||$type_f): ?>
        <a href="books.php" class="btn btn-outline">Clear</a>
      <?php endif; ?>
      <?php if($category): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
    </div>
  </form>

  <!-- CATEGORY PILLS -->
  <div class="cat-pills">
    <a href="books.php<?= $search?'?search='.urlencode($search):'' ?><?= $type_f?'&type='.$type_f:'' ?>"
       class="cat-pill <?= !$category?'active':'' ?>">All</a>
    <?php while($cat = $all_cats->fetch_assoc()):
      $c = trim($cat['cat']); if(!$c) continue; ?>
    <a href="books.php?category=<?= urlencode($c) ?><?= $search?'&search='.urlencode($search):'' ?><?= $type_f?'&type='.$type_f:'' ?>"
       class="cat-pill <?= strtolower(trim($category))===strtolower($c)?'active':'' ?>"><?= htmlspecialchars($c) ?></a>
    <?php endwhile; ?>
  </div>

  <!-- COUNT + ADMIN ACTIONS -->
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
    <p class="mono text-muted" style="font-size:0.75rem;letter-spacing:0.1em;">
      <?= $books->num_rows ?> title<?= $books->num_rows!=1?'s':'' ?> found<?= $search?" for &ldquo;".htmlspecialchars($search)."&rdquo;":'' ?>
    </p>
    <?php if($is_admin): ?>
      <a href="add_book.php" class="btn btn-gold btn-sm">+ Add New Book</a>
    <?php endif; ?>
  </div>

  <!-- GRID -->
  <?php if($books->num_rows===0): ?>
  <div style="text-align:center;padding:5rem 0;">
    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color:var(--border);margin-bottom:1.25rem;"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
    <h4 style="margin-bottom:0.5rem;">No results found</h4>
    <p style="color:var(--muted);font-size:0.88rem;">Try adjusting your search or browse all categories.</p>
    <a href="books.php" class="btn btn-gold mt-3" style="display:inline-flex;margin-top:1rem;">Browse All</a>
  </div>
  <?php else: ?>
  <div class="books-grid">
    <?php while($row = $books->fetch_assoc()): ?>
    <div class="book-card">
      <div class="book-card__img-wrap">
        <span class="book-card__type <?= $row['type']==='online'?'type-online':'type-physical' ?>"><?= $row['type'] ?></span>
        <?php if(!empty($row['image'])): ?>
          <img src="images/<?= htmlspecialchars($row['image']) ?>" class="book-card__img" alt="<?= htmlspecialchars($row['title']) ?>"
               onerror="this.style.display='none'">
        <?php else: ?>
          <div class="book-card__placeholder"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg></div>
        <?php endif; ?>
        <div class="book-card__overlay">
          <div class="book-card__overlay-btns">
            <?php if($row['type']==='online'): ?>
              <a href="read_book.php?id=<?= $row['id'] ?>" class="btn btn-gold btn-sm w-full" style="justify-content:center;">Read Now</a>
            <?php else: ?>
              <a href="borrow.php?book_id=<?= $row['id'] ?>" class="btn btn-gold btn-sm w-full" style="justify-content:center;">Borrow</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="book-card__body">
        <div class="book-card__cat"><?= htmlspecialchars(trim($row['category'])) ?></div>
        <div class="book-card__title"><?= htmlspecialchars($row['title']) ?></div>
        <div class="book-card__author"><?= htmlspecialchars($row['author']) ?></div>
        <?php if($row['type']==='physical' && $row['copies']>0): ?>
          <div class="book-card__copies"><?= $row['copies'] ?> copies available</div>
        <?php endif; ?>
      </div>
      <div class="book-card__footer">
        <span class="book-card__year"><?= $row['year']!='0000'?$row['year']:'' ?></span>
        <div class="action-group">
          <?php if($is_admin): ?>
            <a href="edit_book.php?id=<?= $row['id'] ?>" class="btn btn-outline btn-sm" title="Edit">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              Edit
            </a>
            <button onclick="confirmDelete(<?= $row['id'] ?>, '<?= addslashes($row['title']) ?>')" class="btn btn-danger btn-sm" title="Delete">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            </button>
          <?php else: ?>
            <?php if($row['type']==='online'): ?>
              <a href="read_book.php?id=<?= $row['id'] ?>" class="btn btn-gold btn-sm">Read</a>
            <?php else: ?>
              <a href="borrow.php?book_id=<?= $row['id'] ?>" class="btn btn-dark btn-sm">Borrow</a>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="confirm-delete" id="deleteModal">
  <div class="confirm-box">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--rust);margin-bottom:1rem;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <h4>Delete this book?</h4>
    <p id="deleteMsg">This will permanently remove the book and all associated borrowing records.</p>
    <div class="confirm-box__actions">
      <button onclick="closeDelete()" class="btn btn-outline">Cancel</button>
      <a id="deleteLink" href="#" class="btn btn-danger">Yes, Delete</a>
    </div>
  </div>
</div>

<script>
function confirmDelete(id, title){
  document.getElementById('deleteMsg').textContent = 'This will permanently remove "' + title + '" and all associated borrowing records. This cannot be undone.';
  document.getElementById('deleteLink').href = 'delete_book.php?id=' + id;
  document.getElementById('deleteModal').classList.add('show');
}
function closeDelete(){
  document.getElementById('deleteModal').classList.remove('show');
}
document.getElementById('deleteModal').addEventListener('click', function(e){
  if(e.target===this) closeDelete();
});
</script>

<?php include("footer.php"); ?>
</body>
</html>
