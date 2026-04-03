<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$branches = $conn->query("SELECT * FROM branches ORDER BY branch_name");
$success  = '';
$errors   = [];

if (isset($_POST['add'])) {

    // ---- Collect & validate ----
    $title     = trim($_POST['title']    ?? '');
    $author    = trim($_POST['author']   ?? '');
    $year      = trim($_POST['year']     ?? '');
    $category  = trim($_POST['category'] ?? '');
    $type      = in_array($_POST['type'] ?? '', ['physical','online']) ? $_POST['type'] : 'physical';
    $copies    = max(0, intval($_POST['copies']    ?? 0));
    $branch    = max(1, intval($_POST['branch_id'] ?? 1));
    $isbn      = trim($_POST['isbn']      ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $read_url  = trim($_POST['read_url']  ?? '');

    if ($title  === '') $errors[] = 'Title is required.';
    if ($author === '') $errors[] = 'Author is required.';

    // ---- Cover image ----
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $fn = preg_replace('/[^a-z0-9_]/', '_', strtolower($title)) . '_cover.' . $ext;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], "images/$fn")) {
                $errors[] = 'Cover image upload failed. Check that the /images/ folder is writable.';
            } else {
                $image = $fn;
            }
        } else {
            $errors[] = 'Cover image must be JPG, PNG, GIF, or WEBP.';
        }
    } elseif (!empty($_POST['image_name'])) {
        $image = trim($_POST['image_name']);
    }

    // ---- PDF upload (online books only) ----
    if ($type === 'online') {
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
            $pdf_ext = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
            if ($pdf_ext === 'pdf') {
                $pdf_name = preg_replace('/[^a-z0-9_]/', '_', strtolower($title)) . '.pdf';
                if (!move_uploaded_file($_FILES['pdf_file']['tmp_name'], "uploads/$pdf_name")) {
                    $errors[] = 'PDF upload failed. Check that the /uploads/ folder is writable.';
                } else {
                    $read_url = 'local:' . $pdf_name;
                }
            } else {
                $errors[] = 'The book file must be a PDF (.pdf).';
            }
        } elseif ($_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            // A file was attempted but failed for another reason
            $errors[] = 'PDF upload error (code ' . $_FILES['pdf_file']['error'] . '). Check your server\'s upload_max_filesize setting.';
        }
    }

    // ---- Insert ----
    if (empty($errors)) {
        $t  = $conn->real_escape_string($title);
        $a  = $conn->real_escape_string($author);
        $y  = $conn->real_escape_string($year);
        $ca = $conn->real_escape_string($category);
        $im = $conn->real_escape_string($image);
        $is = $conn->real_escape_string($isbn);
        $pu = $conn->real_escape_string($publisher);
        $ru = $conn->real_escape_string($read_url);

        $sql = "INSERT INTO books
                    (title, author, isbn, publisher, year, type, copies, branch_id, image, category, file_path)
                VALUES
                    ('$t', '$a', '$is', '$pu', '$y', '$type', $copies, $branch, '$im', '$ca', '$ru')";

        $result = $conn->query($sql);

        if ($result) {
            $new_id  = $conn->insert_id;
            $success = "\"$title\" has been added to the catalogue (ID #$new_id).";
        } else {
            // Surface the actual MySQL error so it can be debugged
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Book — Macmillan Library</title>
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
        <div class="eyebrow" style="color:var(--gold);margin-bottom:0.75rem;">Admin</div>
        <h2>Add New Book</h2>
    </div>
</div>

<div class="container" style="padding-top:2.5rem;padding-bottom:5rem;">
<div style="max-width:760px;">

    <?php if ($success): ?>
        <div class="alert alert-success mb-4">
            <?= htmlspecialchars($success) ?>
            &nbsp;<a href="books.php" style="font-weight:600;">View in catalogue</a> or add another below.
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mb-4">
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <!-- BOOK DETAILS -->
        <div class="card mb-4">
            <div class="card__header"><h4 style="margin:0;">Book Details</h4></div>
            <div class="card__body">
                <div class="form-row">
                    <div class="form-group form-col-full">
                        <label class="form-label">Title <span style="color:var(--rust);">*</span></label>
                        <input type="text" name="title" class="form-control"
                               placeholder="e.g. The Alchemist"
                               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Author <span style="color:var(--rust);">*</span></label>
                        <input type="text" name="author" class="form-control"
                               placeholder="Full author name"
                               value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year Published</label>
                        <input type="text" name="year" class="form-control"
                               placeholder="e.g. 2024"
                               maxlength="4"
                               value="<?= htmlspecialchars($_POST['year'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control"
                               placeholder="Academic, Novel, Programming, Story Book…"
                               value="<?= htmlspecialchars($_POST['category'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control"
                               placeholder="978-…"
                               value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Publisher</label>
                        <input type="text" name="publisher" class="form-control"
                               placeholder="Publisher name"
                               value="<?= htmlspecialchars($_POST['publisher'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- AVAILABILITY -->
        <div class="card mb-4">
            <div class="card__header"><h4 style="margin:0;">Availability</h4></div>
            <div class="card__body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Book Type</label>
                        <select name="type" id="typeSelect" class="form-control" onchange="toggleTypeFields()">
                            <option value="physical" <?= ($_POST['type'] ?? '') === 'physical' ? 'selected' : '' ?>>Physical — borrowable from a branch</option>
                            <option value="online"   <?= ($_POST['type'] ?? '') === 'online'   ? 'selected' : '' ?>>Online — readable in the browser</option>
                        </select>
                    </div>
                    <div class="form-group" id="copiesField">
                        <label class="form-label">Number of Copies</label>
                        <input type="number" name="copies" class="form-control"
                               value="<?= intval($_POST['copies'] ?? 1) ?>" min="0">
                    </div>
                    <div class="form-group form-col-full">
                        <label class="form-label">Assign to Branch</label>
                        <select name="branch_id" class="form-control">
                            <?php
                            // Reset result pointer
                            $branches->data_seek(0);
                            while ($br = $branches->fetch_assoc()): ?>
                            <option value="<?= $br['id'] ?>"
                                <?= (intval($_POST['branch_id'] ?? 1) == $br['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($br['branch_name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- ONLINE FILE (shown only when type = online) -->
        <div class="card mb-4" id="onlineSection" style="display:none;">
            <div class="card__header">
                <div>
                    <h4 style="margin:0;">Book File / Read Source</h4>
                    <p style="font-size:0.8rem;color:var(--muted);margin-top:0.2rem;">Upload a PDF, or paste a link to an open-access version. You can also skip this and add it later via Edit.</p>
                </div>
            </div>
            <div class="card__body">
                <!-- PDF Upload -->
                <div style="border:1.5px dashed var(--border);border-radius:var(--r-lg);padding:2rem;text-align:center;margin-bottom:1.5rem;transition:border-color 0.2s;"
                     id="pdfDropZone"
                     ondragover="event.preventDefault();this.style.borderColor='var(--gold)'"
                     ondragleave="this.style.borderColor='var(--border)'"
                     ondrop="handleDrop(event)">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--muted);margin:0 auto 0.75rem;">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>
                    </svg>
                    <div style="font-weight:500;font-size:0.9rem;margin-bottom:0.3rem;">Upload a PDF</div>
                    <div style="font-size:0.8rem;color:var(--muted);margin-bottom:1rem;">Drag and drop, or click to browse. Max file size depends on your server's php.ini settings.</div>
                    <input type="file" name="pdf_file" id="pdfInput" accept=".pdf" style="display:none;" onchange="showPdfName(this)">
                    <button type="button" onclick="document.getElementById('pdfInput').click()" class="btn btn-outline btn-sm">Choose PDF</button>
                    <div id="pdfFileName" style="font-size:0.8rem;color:var(--sage);margin-top:0.75rem;font-family:'DM Mono',monospace;min-height:1.2em;"></div>
                </div>

                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
                    <div style="flex:1;height:1px;background:var(--border);"></div>
                    <span style="font-size:0.72rem;color:var(--muted);font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:0.1em;">or paste a URL</span>
                    <div style="flex:1;height:1px;background:var(--border);"></div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Online Read URL</label>
                    <input type="text" name="read_url" class="form-control"
                           value="<?= htmlspecialchars($_POST['read_url'] ?? '') ?>"
                           placeholder="https://www.gutenberg.org/files/1342/1342-h/1342-h.htm">
                    <div class="form-hint">
                        Works with Project Gutenberg, Internet Archive, and any direct HTTPS URL.
                        Many classics are pre-mapped automatically — you may not need to fill this in.
                        &nbsp;<a href="https://gutenberg.org" target="_blank" style="color:var(--ink);">gutenberg.org</a>
                        &nbsp;·&nbsp;<a href="https://archive.org" target="_blank" style="color:var(--ink);">archive.org</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- COVER IMAGE -->
        <div class="card mb-4">
            <div class="card__header"><h4 style="margin:0;">Cover Image</h4></div>
            <div class="card__body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Upload a cover image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewCover(this)">
                        <div class="form-hint">JPG, PNG, WEBP or GIF. Best ratio: 3:4 (portrait).</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Or use an existing filename</label>
                        <input type="text" name="image_name" class="form-control"
                               placeholder="e.g. gatsby.jpg"
                               value="<?= htmlspecialchars($_POST['image_name'] ?? '') ?>">
                        <div class="form-hint">Must already exist in the <code>/images/</code> folder.</div>
                    </div>
                </div>
                <div id="coverPreview" style="display:none;margin-top:0.75rem;">
                    <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Preview</div>
                    <img id="coverImg" src="" alt="Cover preview" style="width:90px;height:120px;object-fit:cover;border-radius:var(--r);border:1px solid var(--border);">
                </div>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
            <button name="add" type="submit" class="btn btn-gold btn-lg">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add to Catalogue
            </button>
            <a href="books.php" class="btn btn-outline btn-lg">Cancel</a>
        </div>

    </form>
</div>
</div>

<script>
function toggleTypeFields() {
    const t = document.getElementById('typeSelect').value;
    document.getElementById('copiesField').style.display   = t === 'physical' ? '' : 'none';
    document.getElementById('onlineSection').style.display = t === 'online'   ? '' : 'none';
}
// Run on page load to respect any pre-selected value after failed POST
document.addEventListener('DOMContentLoaded', toggleTypeFields);

function showPdfName(input) {
    const el = document.getElementById('pdfFileName');
    if (input.files && input.files[0]) {
        const mb = (input.files[0].size / 1024 / 1024).toFixed(1);
        el.textContent = input.files[0].name + ' · ' + mb + ' MB';
        document.getElementById('pdfDropZone').style.borderColor = 'var(--sage)';
    }
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('pdfDropZone').style.borderColor = 'var(--border)';
    const f = e.dataTransfer.files[0];
    if (f && f.name.toLowerCase().endsWith('.pdf')) {
        const dt = new DataTransfer();
        dt.items.add(f);
        document.getElementById('pdfInput').files = dt.files;
        showPdfName(document.getElementById('pdfInput'));
    }
}

function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('coverImg').src = e.target.result;
            document.getElementById('coverPreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include("footer.php"); ?>
</body>
</html>
