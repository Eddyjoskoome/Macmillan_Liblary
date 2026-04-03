<?php
session_start();
include("config/db.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id   = intval($_GET['id'] ?? 0);
$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
if (!$book) { header("Location: books.php"); exit; }

$branches = $conn->query("SELECT * FROM branches ORDER BY branch_name");
$success  = '';
$error    = '';

if (isset($_POST['update'])) {
    $title     = $conn->real_escape_string(trim($_POST['title']));
    $author    = $conn->real_escape_string(trim($_POST['author']));
    $year      = trim($_POST['year'] ?? '');
    $category  = $conn->real_escape_string(trim($_POST['category']));
    $type      = in_array($_POST['type'], ['physical', 'online']) ? $_POST['type'] : 'physical';
    $copies    = intval($_POST['copies'] ?? 0);
    $branch    = intval($_POST['branch_id'] ?? 1);
    $isbn      = $conn->real_escape_string(trim($_POST['isbn'] ?? ''));
    $publisher = $conn->real_escape_string(trim($_POST['publisher'] ?? ''));
    $read_url  = $conn->real_escape_string(trim($_POST['read_url'] ?? ''));

    // Handle cover image
    $image = $book['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $fn = preg_replace('/[^a-z0-9_]/', '_', strtolower($title)) . '_cover.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "images/$fn");
            $image = $fn;
        } else {
            $error = 'Cover must be JPG, PNG, GIF, or WEBP.';
        }
    } elseif (!empty($_POST['image_name'])) {
        $image = $conn->real_escape_string(trim($_POST['image_name']));
    }

    // Handle PDF upload — only for online books
    if (!$error && $type === 'online') {
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
            $pdf_ext = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
            if ($pdf_ext === 'pdf') {
                $pdf_name = preg_replace('/[^a-z0-9_]/', '_', strtolower($title)) . '.pdf';
                move_uploaded_file($_FILES['pdf_file']['tmp_name'], "uploads/$pdf_name");
                $read_url = 'local:' . $pdf_name;
            } else {
                $error = 'Book file must be a PDF.';
            }
        }
        // If no new PDF uploaded, keep the existing read URL / file_path
        if (empty($read_url) && !empty($book['file_path'])) {
            $read_url = $conn->real_escape_string($book['file_path']);
        }
    }

    if (!$error && $title && $author) {
        $t  = $conn->real_escape_string($title);
        $a  = $conn->real_escape_string($author);
        $y  = $conn->real_escape_string($year);
        $ca = $conn->real_escape_string($category);
        $im = $conn->real_escape_string($image);
        $is = $conn->real_escape_string($isbn);
        $pu = $conn->real_escape_string($publisher);
        $ru = $conn->real_escape_string($read_url);

        $result = $conn->query("UPDATE books SET
            title='$t', author='$a', isbn='$is', publisher='$pu',
            year='$y', type='$type', copies=$copies, branch_id=$branch,
            image='$im', category='$ca', file_path='$ru'
            WHERE id=$id");

        if ($result) {
            $success = 'Book updated successfully.';
            $book    = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    } elseif (!$error) {
        $error = 'Title and Author are required.';
    }
}

// Determine current file type
$current_file  = $book['file_path'] ?? '';
$is_local_pdf  = str_starts_with($current_file, 'local:');
$local_pdf_name = $is_local_pdf ? substr($current_file, 6) : '';
$is_url        = !$is_local_pdf && !empty($current_file);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Book — Macmillan Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<div class="page-hdr">
    <div class="container">
        <div style="margin-bottom:0.6rem;">
            <a href="books.php" style="color:rgba(255,255,255,0.4);font-size:0.8rem;display:inline-flex;align-items:center;gap:0.4rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Catalogue
            </a>
        </div>
        <div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Admin · Editing</div>
        <h2>Edit Book</h2>
    </div>
</div>

<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">
<div style="max-width:840px;">

    <?php if ($success): ?>
        <div class="alert alert-success mb-4"><?= $success ?> <a href="books.php">Back to catalogue</a></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger mb-4"><?= $error ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:200px 1fr;gap:2.5rem;align-items:start;">

        <!-- COVER SIDEBAR -->
        <div>
            <div style="font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);margin-bottom:0.65rem;">Current Cover</div>
            <div id="coverWrap" style="border-radius:var(--r-lg);overflow:hidden;border:1px solid var(--border);aspect-ratio:3/4;background:var(--cream);">
                <?php if (!empty($book['image'])): ?>
                    <img id="coverImg" src="images/<?= htmlspecialchars($book['image']) ?>"
                         style="width:100%;height:100%;object-fit:cover;"
                         onerror="this.parentElement.innerHTML='<div style=\'height:100%;display:flex;align-items:center;justify-content:center;color:var(--border)\'><svg width=36 height=36 viewBox=\'0 0 24 24\' fill=none stroke=currentColor stroke-width=1><path d=\'M4 19.5A2.5 2.5 0 016.5 17H20\'/><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z\'/></svg></div>'">
                <?php else: ?>
                    <div id="coverImg" style="height:100%;display:flex;align-items:center;justify-content:center;color:var(--border);">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
                    </div>
                <?php endif; ?>
            </div>

            <!-- File status -->
            <div style="margin-top:1.25rem;">
                <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Read File</div>
                <?php if ($is_local_pdf): ?>
                    <div style="font-size:0.8rem;color:var(--sage);display:flex;align-items:center;gap:0.4rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        PDF uploaded
                    </div>
                    <div class="mono" style="font-size:0.7rem;color:var(--muted);margin-top:0.2rem;word-break:break-all;"><?= htmlspecialchars($local_pdf_name) ?></div>
                <?php elseif ($is_url): ?>
                    <div style="font-size:0.8rem;color:var(--sage);display:flex;align-items:center;gap:0.4rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        URL set
                    </div>
                <?php elseif ($book['type'] === 'online'): ?>
                    <div style="font-size:0.8rem;color:var(--muted);font-style:italic;">No file yet</div>
                <?php else: ?>
                    <div style="font-size:0.8rem;color:var(--muted);">Physical book</div>
                <?php endif; ?>
            </div>

            <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:0.5rem;">
                <?php if ($book['type'] === 'online'): ?>
                    <a href="read_book.php?id=<?= $id ?>" class="btn btn-gold btn-sm" style="justify-content:center;">Preview Reader</a>
                <?php endif; ?>
                <button type="button" onclick="confirmDelete(<?= $id ?>, '<?= addslashes($book['title']) ?>')"
                        class="btn btn-danger btn-sm" style="justify-content:center;">
                    Delete Book
                </button>
            </div>
        </div>

        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data">

            <div class="card mb-4">
                <div class="card__header">
                    <h4 style="margin:0;">Book Details</h4>
                    <span class="badge badge-<?= $book['type'] === 'online' ? 'online' : 'physical' ?>"><?= $book['type'] ?></span>
                </div>
                <div class="card__body">
                    <div class="form-row">
                        <div class="form-group form-col-full">
                            <label class="form-label">Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Author *</label>
                            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year</label>
                            <input type="text" name="year" class="form-control" maxlength="4" placeholder="e.g. 2024" value="<?= ($book['year'] && $book['year'] !== '0000') ? htmlspecialchars($book['year']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" value="<?= htmlspecialchars(trim($book['category'])) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($book['isbn'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Publisher</label>
                            <input type="text" name="publisher" class="form-control" value="<?= htmlspecialchars($book['publisher'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card__header"><h4 style="margin:0;">Availability</h4></div>
                <div class="card__body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Book Type</label>
                            <select name="type" id="typeSelect" class="form-control" onchange="toggleTypeFields()">
                                <option value="physical" <?= $book['type'] === 'physical' ? 'selected' : '' ?>>Physical</option>
                                <option value="online"   <?= $book['type'] === 'online'   ? 'selected' : '' ?>>Online</option>
                            </select>
                        </div>
                        <div class="form-group" id="copiesField" style="<?= $book['type'] === 'online' ? 'display:none' : '' ?>">
                            <label class="form-label">Copies</label>
                            <input type="number" name="copies" class="form-control" value="<?= $book['copies'] ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-control">
                                <?php while ($br = $branches->fetch_assoc()): ?>
                                <option value="<?= $br['id'] ?>" <?= $book['branch_id'] == $br['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($br['branch_name']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ONLINE FILE SECTION -->
            <div class="card mb-4" id="onlineSection" style="<?= $book['type'] === 'physical' ? 'display:none' : '' ?>">
                <div class="card__header">
                    <div>
                        <h4 style="margin:0;">Book File / Read Source</h4>
                        <p style="font-size:0.8rem;color:var(--muted);margin-top:0.2rem;">Upload a new PDF to replace the current file, or update the URL.</p>
                    </div>
                </div>
                <div class="card__body">
                    <!-- Current file info -->
                    <?php if ($is_local_pdf || $is_url): ?>
                    <div style="background:var(--cream);border-radius:var(--r);padding:0.85rem 1rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.75rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--sage);flex-shrink:0;">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/>
                        </svg>
                        <div>
                            <div style="font-size:0.8rem;font-weight:500;">Current: <?= $is_local_pdf ? htmlspecialchars($local_pdf_name) : 'External URL' ?></div>
                            <div style="font-size:0.73rem;color:var(--muted);">Uploading a new PDF or entering a new URL will replace this.</div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Upload new PDF -->
                    <div style="border:1.5px dashed var(--border);border-radius:var(--r-lg);padding:1.5rem;text-align:center;margin-bottom:1.25rem;" id="pdfDropZone"
                         ondragover="event.preventDefault();this.style.borderColor='var(--gold)'"
                         ondragleave="this.style.borderColor='var(--border)'"
                         ondrop="handleDrop(event)">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--muted);margin:0 auto 0.6rem;">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>
                        </svg>
                        <div style="font-size:0.85rem;font-weight:500;margin-bottom:0.3rem;">Upload new PDF (optional)</div>
                        <div style="font-size:0.78rem;color:var(--muted);margin-bottom:0.85rem;">Replaces the existing file. Max 50MB.</div>
                        <input type="file" name="pdf_file" id="pdfInput" accept=".pdf" style="display:none;" onchange="showPdfName(this)">
                        <button type="button" onclick="document.getElementById('pdfInput').click()" class="btn btn-outline btn-sm">Choose PDF</button>
                        <div id="pdfFileName" style="font-size:0.78rem;color:var(--sage);margin-top:0.6rem;font-family:'DM Mono',monospace;"></div>
                    </div>

                    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
                        <div style="flex:1;height:1px;background:var(--border);"></div>
                        <span style="font-size:0.72rem;color:var(--muted);font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:0.1em;">or</span>
                        <div style="flex:1;height:1px;background:var(--border);"></div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Online Read URL</label>
                        <input type="text" name="read_url" class="form-control"
                               value="<?= $is_url ? htmlspecialchars($current_file) : '' ?>"
                               placeholder="https://www.gutenberg.org/files/…">
                        <div class="form-hint">Leave blank to keep the current PDF file. Enter a new URL to replace it.</div>
                    </div>
                </div>
            </div>

            <!-- COVER IMAGE -->
            <div class="card mb-4">
                <div class="card__header"><h4 style="margin:0;">Cover Image</h4></div>
                <div class="card__body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Upload new cover</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewCover(this)">
                            <div class="form-hint">Leave blank to keep the current cover.</div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Or use existing filename</label>
                            <input type="text" name="image_name" class="form-control"
                                   placeholder="e.g. gatsby.jpg" value="<?= htmlspecialchars($book['image'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button name="update" type="submit" class="btn btn-gold btn-lg">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Save Changes
                </button>
                <a href="books.php" class="btn btn-outline btn-lg">Cancel</a>
            </div>

        </form>
    </div>
</div>
</div>

<!-- DELETE MODAL -->
<div class="confirm-delete" id="deleteModal">
    <div class="confirm-box">
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--rust);margin-bottom:1rem;">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <h4>Delete this book?</h4>
        <p id="deleteMsg" style="color:var(--muted);font-size:0.88rem;line-height:1.6;margin:0.75rem 0 2rem;"></p>
        <div class="confirm-box__actions">
            <button onclick="document.getElementById('deleteModal').classList.remove('show')" class="btn btn-outline">Cancel</button>
            <a id="deleteLink" href="#" class="btn btn-danger">Delete Permanently</a>
        </div>
    </div>
</div>

<script>
function toggleTypeFields() {
    const t = document.getElementById('typeSelect').value;
    document.getElementById('copiesField').style.display   = t === 'physical' ? '' : 'none';
    document.getElementById('onlineSection').style.display = t === 'online'   ? '' : 'none';
}
function showPdfName(input) {
    if (input.files && input.files[0]) {
        document.getElementById('pdfFileName').textContent =
            input.files[0].name + ' (' + (input.files[0].size/1024/1024).toFixed(1) + ' MB)';
        document.getElementById('pdfDropZone').style.borderColor = 'var(--sage)';
    }
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('pdfDropZone').style.borderColor = 'var(--border)';
    const f = e.dataTransfer.files[0];
    if (f && f.name.endsWith('.pdf')) {
        const dt = new DataTransfer(); dt.items.add(f);
        document.getElementById('pdfInput').files = dt.files;
        showPdfName(document.getElementById('pdfInput'));
    }
}
function previewCover(input) {
    if (input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = e => {
            const img = document.querySelector('#coverWrap img') || document.getElementById('coverImg');
            if (img && img.tagName === 'IMG') { img.src = e.target.result; }
        };
        r.readAsDataURL(input.files[0]);
    }
}
function confirmDelete(id, title) {
    document.getElementById('deleteMsg').textContent =
        'Permanently delete "' + title + '"? This will also remove all borrowing records for this book.';
    document.getElementById('deleteLink').href = 'delete_book.php?id=' + id;
    document.getElementById('deleteModal').classList.add('show');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('show');
});
</script>

<?php include("footer.php"); ?>
</body>
</html>
