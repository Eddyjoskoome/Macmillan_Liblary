<?php
session_start();
include("config/db.php");
$total_books  = $conn->query("SELECT COUNT(*) as t FROM books")->fetch_assoc()['t'];
$total_online = $conn->query("SELECT COUNT(*) as t FROM books WHERE type='online'")->fetch_assoc()['t'];
$total_users  = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
$total_borrow = $conn->query("SELECT COUNT(*) as t FROM borrowings")->fetch_assoc()['t'];
$featured     = $conn->query("SELECT * FROM books WHERE image IS NOT NULL AND image != '' ORDER BY RAND() LIMIT 5");
$new_books    = $conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 4");
$categories   = $conn->query("SELECT TRIM(category) as cat, COUNT(*) as c FROM books WHERE category != '' GROUP BY TRIM(category) ORDER BY c DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Macmillan Library — Nairobi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<!-- HERO -->
<section class="hero">
  <div class="hero__bg"></div>
  <div class="hero__overlay"></div>
  <div class="hero__texture"></div>
  <div class="hero__accent"></div>

  <div class="hero__floater">
    <div class="hero__stat">
      <div class="hero__stat-n"><?= $total_books ?>+</div>
      <div class="hero__stat-l">Titles</div>
    </div>
    <div class="hero__stat">
      <div class="hero__stat-n"><?= $total_online ?></div>
      <div class="hero__stat-l">Online Books</div>
    </div>
    <div class="hero__stat">
      <div class="hero__stat-n">7</div>
      <div class="hero__stat-l">Branches</div>
    </div>
  </div>

  <div class="hero__content">
    <div class="hero__eyebrow">Macmillan Library · Nairobi, Kenya</div>
    <h1 class="hero__title">
      Every great story<br>begins with a <em>book.</em>
    </h1>
    <p class="hero__sub">
      Browse thousands of academic texts, novels, and digital resources.
      Borrow from our branches or read online — anytime, anywhere.
    </p>
    <div class="hero__actions">
      <a href="books.php" class="btn btn-gold btn-lg">Browse Catalogue</a>
      <a href="register.php" class="btn btn-ghost btn-lg">Create Account</a>
    </div>
    <div class="hero__search">
      <span class="hero__search-label">Quick Search</span>
      <form action="books.php" method="GET">
        <div class="hero__search-bar">
          <input type="text" name="search" placeholder="Title, author, category...">
          <button type="submit">Search</button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-strip">
  <div class="marquee-track">
    <?php for($i=0;$i<2;$i++): ?>
    <div class="marquee-item">Academic Texts</div>
    <div class="marquee-item">Classic Novels</div>
    <div class="marquee-item">Programming Books</div>
    <div class="marquee-item">Story Books</div>
    <div class="marquee-item">Magazines</div>
    <div class="marquee-item">Online Reading</div>
    <div class="marquee-item">7 Nairobi Branches</div>
    <div class="marquee-item">Free Registration</div>
    <?php endfor; ?>
  </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
  <div class="container">
    <div class="stats-bar__grid">
      <div class="stats-bar__item">
        <div class="stats-bar__n"><?= $total_books ?></div>
        <div class="stats-bar__l">Total Titles</div>
      </div>
      <div class="stats-bar__item">
        <div class="stats-bar__n"><?= $total_online ?></div>
        <div class="stats-bar__l">Online Books</div>
      </div>
      <div class="stats-bar__item">
        <div class="stats-bar__n"><?= $total_users ?></div>
        <div class="stats-bar__l">Members</div>
      </div>
      <div class="stats-bar__item">
        <div class="stats-bar__n"><?= $total_borrow ?></div>
        <div class="stats-bar__l">Books Borrowed</div>
      </div>
    </div>
  </div>
</div>

<!-- FEATURED BOOKS -->
<section class="section">
  <div class="container">
    <div class="sh">
      <div>
        <div class="eyebrow sh__eyebrow">Handpicked Selection</div>
        <h2>Featured Titles</h2>
      </div>
      <a href="books.php" class="btn btn-outline">View full catalogue</a>
    </div>
    <div class="books-grid">
      <?php while($row = $featured->fetch_assoc()):
        $has_img = !empty($row['image']);
      ?>
      <div class="book-card fade-up">
        <div class="book-card__img-wrap">
          <span class="book-card__type <?= $row['type']==='online'?'type-online':'type-physical' ?>">
            <?= $row['type'] ?>
          </span>
          <?php if($has_img): ?>
            <img src="images/<?= htmlspecialchars($row['image']) ?>"
                 class="book-card__img" alt="<?= htmlspecialchars($row['title']) ?>"
                 onerror="this.parentElement.innerHTML='<div class=\'book-card__placeholder\'><svg width=\'36\' height=\'36\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'1\'><path d=\'M4 19.5A2.5 2.5 0 016.5 17H20\'/><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z\'/></svg></div>'">
          <?php else: ?>
            <div class="book-card__placeholder">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
            </div>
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
        </div>
        <div class="book-card__footer">
          <span class="book-card__year"><?= $row['year'] != '0000' ? $row['year'] : '' ?></span>
          <?php if($row['type']==='online'): ?>
            <a href="read_book.php?id=<?= $row['id'] ?>" class="btn btn-gold btn-sm">Read</a>
          <?php else: ?>
            <a href="borrow.php?book_id=<?= $row['id'] ?>" class="btn btn-dark btn-sm">Borrow</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section section--alt">
  <div class="container">
    <div class="sh">
      <div>
        <div class="eyebrow sh__eyebrow">Browse</div>
        <h2>Explore by Category</h2>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:1.25rem;">
      <?php
      $cat_icons = [
        'Academic'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>',
        'Novel'       => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>',
        'Programming' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
        'Magazine'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/></svg>',
        'Story Book'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'Academy'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
      ];
      while($cat = $categories->fetch_assoc()):
        $c = trim($cat['cat']); if(!$c) continue;
        $icon = $cat_icons[$c] ?? $cat_icons['Novel'];
      ?>
      <a href="books.php?category=<?= urlencode($c) ?>"
         style="display:block;padding:1.75rem 1.5rem;background:white;border:1px solid var(--border);border-radius:var(--r-lg);transition:all .2s;text-decoration:none;"
         onmouseover="this.style.borderColor='var(--gold)';this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow)'"
         onmouseout="this.style.borderColor='var(--border)';this.style.transform='';this.style.boxShadow=''">
        <div style="color:var(--gold);margin-bottom:1rem;"><?= $icon ?></div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:600;color:var(--ink);margin-bottom:0.2rem;"><?= htmlspecialchars($c) ?></div>
        <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.12em;color:var(--muted);"><?= $cat['c'] ?> title<?= $cat['c']!=1?'s':'' ?></div>
      </a>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- NEW ARRIVALS (dark section) -->
<section class="section section--dark">
  <div class="container">
    <div class="sh sh--dark">
      <div>
        <div class="eyebrow sh__eyebrow">Just Added</div>
        <h2 style="color:#fff;">New Arrivals</h2>
      </div>
      <a href="books.php" class="btn btn-ghost">Full catalogue</a>
    </div>
    <div class="books-grid">
      <?php while($row = $new_books->fetch_assoc()): ?>
      <div class="book-card fade-up">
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
                <a href="read_book.php?id=<?= $row['id'] ?>" class="btn btn-gold btn-sm w-full" style="justify-content:center;">Read</a>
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
        </div>
        <div class="book-card__footer">
          <span class="book-card__year"><?= $row['year']!='0000'?$row['year']:'' ?></span>
          <?php if($row['type']==='online'): ?>
            <a href="read_book.php?id=<?= $row['id'] ?>" class="btn btn-gold btn-sm">Read</a>
          <?php else: ?>
            <a href="borrow.php?book_id=<?= $row['id'] ?>" class="btn btn-dark btn-sm">Borrow</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section section--ink">
  <div class="container">
    <div class="sh sh--dark" style="margin-bottom:3rem;">
      <div>
        <div class="eyebrow sh__eyebrow">What We Offer</div>
        <h2 style="color:#fff;">Everything you need<br>from a <em style="color:var(--gold)">modern library</em></h2>
      </div>
    </div>
    <div class="feature-grid">
      <?php
      $features = [
        ['icon'=>'<path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>',
         'title'=>'Academic Collection',
         'desc'=>'Thousands of textbooks, research papers, and academic resources covering computer science, medicine, law, and more.'],
        ['icon'=>'<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
         'title'=>'Read Online Anywhere',
         'desc'=>'Access our entire digital catalogue from any device — laptop, phone, or tablet — through our protected reader.'],
        ['icon'=>'<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
         'title'=>'7 Nairobi Branches',
         'desc'=>'Pick up and return physical books at any of our 7 locations: Kilimani, Kileshwa, Buruburu, Ngong Road, Kiambu, Westlands, and Main Branch.'],
        ['icon'=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
         'title'=>'Protected Reading',
         'desc'=>'Our digital reader is built with anti-copy and anti-screenshot protections to respect author copyrights.'],
      ];
      foreach($features as $f): ?>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><?= $f['icon'] ?></svg>
        </div>
        <h4><?= $f['title'] ?></h4>
        <p><?= $f['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section section--alt">
  <div class="container">
    <div class="sh">
      <div>
        <div class="eyebrow sh__eyebrow">Getting Started</div>
        <h2>How It Works</h2>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0;">
      <?php
      $steps=[
        ['n'=>'01','t'=>'Register Free','d'=>'Create an account in under a minute with just your name and email.'],
        ['n'=>'02','t'=>'Browse the Catalogue','d'=>'Search and filter through thousands of physical and digital titles.'],
        ['n'=>'03','t'=>'Read or Borrow','d'=>'Read online instantly or borrow a physical copy from any branch.'],
        ['n'=>'04','t'=>'Return on Time','d'=>'Return within 7 days. Track everything from your personal dashboard.'],
      ];
      foreach($steps as $i=>$s): ?>
      <div style="padding:2.5rem 2rem;<?= $i<count($steps)-1?'border-right:1px solid var(--border)':'' ?>;position:relative;">
        <div style="font-family:'Cormorant Garamond',serif;font-size:3.5rem;font-weight:300;color:var(--gold);opacity:0.3;line-height:1;margin-bottom:1rem;"><?= $s['n'] ?></div>
        <h4 style="margin-bottom:0.5rem;"><?= $s['t'] ?></h4>
        <p style="font-size:0.85rem;color:var(--muted);line-height:1.65;"><?= $s['d'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section section--dark" style="padding:4rem 0;">
  <div class="container text-center">
    <div class="eyebrow" style="justify-content:center;margin-bottom:1.5rem;">Join Today</div>
    <h2 style="color:#fff;max-width:560px;margin:0 auto 1.25rem;">"The more that you read, the more things you will know."</h2>
    <p style="color:rgba(255,255,255,0.4);margin-bottom:2.5rem;font-style:italic;">— Dr. Seuss</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
      <a href="register.php" class="btn btn-gold btn-lg">Create Free Account</a>
      <a href="books.php"    class="btn btn-ghost btn-lg">Browse Books</a>
    </div>
  </div>
</section>

<?php include("footer.php"); ?>
</body>
</html>
