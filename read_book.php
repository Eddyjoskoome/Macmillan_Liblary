<?php
session_start();
include("config/db.php");

if (!isset($_GET['id'])) { header("Location: books.php"); exit; }
$id   = intval($_GET['id']);
$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
if (!$book) { header("Location: books.php"); exit; }

// ---- Open-access URL map (pre-mapped classics — no setup needed) ----
$url_map = [
    'The Great Gatsby'                    => 'https://www.gutenberg.org/files/64317/64317-h/64317-h.htm',
    'Pride and Prejudice'                 => 'https://www.gutenberg.org/files/1342/1342-h/1342-h.htm',
    '1984'                                => 'https://www.gutenberg.org/files/61053/61053-h/61053-h.htm',
    'The Lion the Witch and the Wardrobe' => 'https://www.gutenberg.org/files/69765/69765-h/69765-h.htm',
    "Charlotte's Web"                     => 'https://archive.org/embed/charlottesweb00whit_0',
    'The Little Prince'                   => 'https://www.gutenberg.org/files/61313/61313-h/61313-h.htm',
    'Alice in Wonderland'                 => 'https://www.gutenberg.org/files/11/11-h/11-h.htm',
    'Treasure Island'                     => 'https://www.gutenberg.org/files/120/120-h/120-h.htm',
    'The Adventures of Tom Sawyer'        => 'https://www.gutenberg.org/files/74/74-h/74-h.htm',
    'Aesops Fables'                       => 'https://www.gutenberg.org/files/21/21-h/21-h.htm',
    'Peter Pan'                           => 'https://www.gutenberg.org/files/16/16-h/16-h.htm',
    'Romeo and Juliet'                    => 'https://www.gutenberg.org/files/1112/1112-h/1112-h.htm',
    'Frankenstein'                        => 'https://www.gutenberg.org/files/84/84-h/84-h.htm',
    'The Iliad'                           => 'https://www.gutenberg.org/files/6130/6130-h/6130-h.htm',
    'The Odyssey'                         => 'https://www.gutenberg.org/files/1727/1727-h/1727-h.htm',
    'Moby Dick'                           => 'https://www.gutenberg.org/files/2701/2701-h/2701-h.htm',
    'Dracula'                             => 'https://www.gutenberg.org/files/345/345-h/345-h.htm',
    'The Jungle Book'                     => 'https://www.gutenberg.org/files/236/236-h/236-h.htm',
    'Around the World in 80 Days'         => 'https://www.gutenberg.org/files/103/103-h/103-h.htm',
    'The Art of War'                      => 'https://www.gutenberg.org/files/132/132-h/132-h.htm',
    'Think and Grow Rich'                 => 'https://www.gutenberg.org/files/1268/1268-h/1268-h.htm',
    'Design Patterns'                     => 'https://archive.org/embed/design-patterns-elements-of-reusable-object-oriented-software',
    'Modern Operating Systems'            => 'https://archive.org/embed/ModernOperatingSystems4thEdition',
    'Introduction to Algorithms'          => 'https://archive.org/embed/IntroductionToAlgorithms3rd',
    'Introduction to Machine Learning'    => 'https://archive.org/embed/introductiontoml00alpa',
    'Machine Learning'                    => 'https://archive.org/embed/machine-learning-tom-m.-mitchell',
    'Web Development'                     => 'https://archive.org/embed/webdesignwithhtm00duck',
    'Database System Concepts'            => 'https://archive.org/embed/databasesystemco0000silb',
];

$stored_path = $book['file_path'] ?? '';
$is_local    = str_starts_with($stored_path, 'local:');
$local_pdf   = $is_local ? 'uploads/' . substr($stored_path, 6) : '';
$ext_url     = (!$is_local && !empty($stored_path)) ? $stored_path : ($url_map[$book['title']] ?? null);

// Decide what to show
if ($is_local && file_exists($local_pdf)) {
    $mode      = 'local_pdf';
    $frame_src = $local_pdf;
} elseif ($ext_url) {
    $mode      = 'external';
    $frame_src = $ext_url;
} else {
    $mode      = 'unavailable';
    $frame_src = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($book['title']) ?> — Read</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Watermark overlay — won't stop determined users but blocks casual screenshots */
        .reader-watermark {
            position: fixed; inset: 0; pointer-events: none; z-index: 9999;
            background: repeating-linear-gradient(
                -45deg,
                transparent, transparent 88px,
                rgba(201,169,110,0.028) 88px, rgba(201,169,110,0.028) 90px
            );
        }
        /* Block text selection inside reader */
        .reader-frame { -webkit-user-select: none; user-select: none; }
    </style>
</head>
<body style="background:var(--ink);margin:0;">

<div class="reader-wrap">

    <!-- TOP BAR -->
    <div class="reader-bar">
        <div>
            <div class="reader-title"><?= htmlspecialchars($book['title']) ?></div>
            <div class="reader-author">
                <?= htmlspecialchars($book['author']) ?>
                &nbsp;·&nbsp; <?= htmlspecialchars(trim($book['category'])) ?>
                <?php if ($mode === 'local_pdf'): ?>
                    &nbsp;·&nbsp; <span style="color:var(--gold);font-size:0.6rem;font-family:'DM Mono',monospace;letter-spacing:0.12em;">UPLOADED PDF</span>
                <?php elseif ($mode === 'external'): ?>
                    &nbsp;·&nbsp; <span style="color:rgba(255,255,255,0.3);font-size:0.6rem;font-family:'DM Mono',monospace;letter-spacing:0.12em;">OPEN ACCESS</span>
                <?php endif; ?>
            </div>
        </div>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
            <?php if ($mode === 'external' && str_contains($frame_src, 'gutenberg')): ?>
                <a href="<?= htmlspecialchars($frame_src) ?>" target="_blank" class="btn btn-ghost btn-sm">Open in New Tab</a>
            <?php endif; ?>
            <?php if ($mode === 'local_pdf'): ?>
                <!-- For local PDFs, don't show download link — reading only -->
                <span style="font-family:'DM Mono',monospace;font-size:0.65rem;color:rgba(255,255,255,0.3);letter-spacing:0.12em;">READ ONLY</span>
            <?php endif; ?>
            <a href="books.php" class="btn btn-gold btn-sm">Back to Catalogue</a>
        </div>
    </div>

    <!-- READER BODY -->
    <div class="reader-body">

        <?php if ($mode === 'unavailable'): ?>
        <div style="text-align:center;padding:5rem 2rem;color:rgba(255,255,255,0.5);max-width:480px;margin:0 auto;">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="opacity:0.3;margin:0 auto 1.5rem;">
                <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
            </svg>
            <h3 style="color:#fff;margin-bottom:0.75rem;">Digital version not available yet</h3>
            <p style="font-size:0.88rem;line-height:1.7;margin-bottom:2rem;">
                This title does not have a digital file linked yet.
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="edit_book.php?id=<?= $id ?>" style="color:var(--gold);">Upload a PDF or add a URL</a> to enable reading.
                <?php else: ?>
                    Ask a librarian or visit a branch to borrow the physical copy.
                <?php endif; ?>
            </p>
            <a href="books.php" class="btn btn-ghost">Back to Catalogue</a>
        </div>

        <?php else: ?>
        <div class="reader-frame" style="width:100%;max-width:940px;min-height:80vh;border-radius:var(--r-lg);overflow:hidden;background:#fff;">
            <div class="reader-watermark"></div>
            <iframe
                src="<?= htmlspecialchars($frame_src) ?>"
                style="width:100%;height:82vh;border:none;display:block;"
                title="<?= htmlspecialchars($book['title']) ?>"
                sandbox="allow-same-origin allow-scripts allow-popups allow-forms"
                oncontextmenu="return false;"
            ></iframe>
        </div>
        <p style="text-align:center;color:rgba(255,255,255,0.2);font-size:0.68rem;margin-top:0.85rem;font-family:'DM Mono',monospace;letter-spacing:0.1em;">
            <?= $mode === 'local_pdf' ? 'Uploaded PDF · Protected Reading Environment' : 'Open Access · Served via ' . parse_url($frame_src, PHP_URL_HOST) ?>
        </p>
        <?php endif; ?>

    </div>
</div>

<script>
// Block right-click
document.addEventListener('contextmenu', e => e.preventDefault());
// Block PrintScreen and common screenshot shortcuts
document.addEventListener('keydown', e => {
    if (e.key === 'PrintScreen') { e.preventDefault(); return false; }
    if ((e.metaKey || e.ctrlKey) && e.shiftKey && ['s','S','3','4','5'].includes(e.key)) {
        e.preventDefault(); return false;
    }
    // Block Ctrl+S (save page)
    if ((e.metaKey || e.ctrlKey) && (e.key === 's' || e.key === 'S')) {
        e.preventDefault(); return false;
    }
    // Block Ctrl+P (print)
    if ((e.metaKey || e.ctrlKey) && (e.key === 'p' || e.key === 'P')) {
        e.preventDefault(); return false;
    }
});
</script>

</body>
</html>
