<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/csrf.php";
require_once __DIR__ . "/../config/upload.php";
require_admin();

$pageTitle = "Gallery";
$active = "gallery";
$msg = "";

$action = $_GET["action"] ?? "";
$id = (int)($_GET["id"] ?? 0);

// CREATE
if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "create") {
  csrf_check();
  try {
    $title = trim($_POST["title"] ?? "");
    $path = upload_image("image", "gallery");
    $stmt = $pdo->prepare("INSERT INTO gallery_images(title,image_path,is_active) VALUES(?,?,1)");
    $stmt->execute([$title ?: null, $path]);
    $msg = "✅ Gallery image added!";
  } catch (Throwable $e) {
    $msg = "❌ " . $e->getMessage();
  }
}

// UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "update" && $id > 0) {
  csrf_check();
  $stmt = $pdo->prepare("SELECT * FROM gallery_images WHERE id=?");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  if (!$row) die("Not found");

  $title = trim($_POST["title"] ?? "");
  $is_active = isset($_POST["is_active"]) ? 1 : 0;
  $imgPath = $row["image_path"];

  if (!empty($_FILES["image"]["name"])) {
    try {
      $newPath = upload_image("image", "gallery");
      safe_delete_upload($imgPath);
      $imgPath = $newPath;
    } catch (Throwable $e) {
      $msg = "❌ Upload error: " . $e->getMessage();
    }
  }

  $stmt = $pdo->prepare("UPDATE gallery_images SET title=?, image_path=?, is_active=? WHERE id=?");
  $stmt->execute([$title ?: null, $imgPath, $is_active, $id]);
  $msg = "✅ Updated!";
}

// DELETE
if ($action === "delete" && $id > 0) {
  $stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id=?");
  $stmt->execute([$id]);
  $r = $stmt->fetch();
  if ($r) safe_delete_upload($r["image_path"]);

  $stmt = $pdo->prepare("DELETE FROM gallery_images WHERE id=?");
  $stmt->execute([$id]);
  header("Location: gallery.php");
  exit;
}

$rows = $pdo->query("SELECT * FROM gallery_images ORDER BY id DESC")->fetchAll();

$edit = null;
if ($action === "edit" && $id > 0) {
  $stmt = $pdo->prepare("SELECT * FROM gallery_images WHERE id=?");
  $stmt->execute([$id]);
  $edit = $stmt->fetch();
}

require __DIR__ . "/partials/head.php";
?>
<div class="d-flex">
  <?php require __DIR__ . "/partials/sidebar.php"; ?>

  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-0">Gallery</h2>
        <div class="muted">CRUD for Gallery images.</div>
      </div>
      <a class="btn btn-outline-light" href="../gallery.html" target="_blank"><i class="ri-external-link-line"></i> Open Page</a>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card p-3 mb-4">
      <h5 class="mb-3"><?= $edit ? "Edit Gallery Image" : "Add New Gallery Image" ?></h5>

      <form method="post" enctype="multipart/form-data" action="gallery.php?action=<?= $edit ? "update&id=".$edit["id"] : "create" ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input class="form-control" name="title" value="<?= htmlspecialchars($edit["title"] ?? "") ?>" placeholder="Optional title">
          </div>
          <div class="col-md-6">
            <label class="form-label">Image <?= $edit ? "(optional replace)" : "" ?></label>
            <input class="form-control" type="file" name="image" accept="image/*" <?= $edit ? "" : "required" ?>>
          </div>
          <?php if ($edit): ?>
          <div class="col-12">
            <label class="form-check-label">
              <input class="form-check-input" type="checkbox" name="is_active" <?= $edit["is_active"] ? "checked" : "" ?>>
              Active (show on website)
            </label>
          </div>
          <?php endif; ?>
        </div>

        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-warning"><?= $edit ? "Update" : "Add" ?></button>
          <?php if ($edit): ?>
            <a class="btn btn-outline-light" href="gallery.php">Cancel</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card p-3">
      <h5 class="mb-3">All Gallery Images</h5>
      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle mb-0">
          <thead>
            <tr>
              <th>#</th><th>Preview</th><th>Title</th><th>Active</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <td><?= (int)$r["id"] ?></td>
                <td><img class="img-thumb" src="../<?= htmlspecialchars($r["image_path"]) ?>" alt=""></td>
                <td><?= htmlspecialchars($r["title"] ?? "-") ?></td>
                <td><?= $r["is_active"] ? "Yes" : "No" ?></td>
                <td class="d-flex gap-2">
                  <a class="btn btn-sm btn-info" href="gallery.php?action=edit&id=<?= (int)$r["id"] ?>">Edit</a>
                  <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')" href="gallery.php?action=delete&id=<?= (int)$r["id"] ?>">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>
<?php require __DIR__ . "/partials/foot.php"; ?>
