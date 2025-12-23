<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$action = $_POST['action'] ?? $_GET['action'] ?? null;

if ($action === 'create') {
  $stmt = $pdo->prepare("INSERT INTO books(title, author, `year`, available) VALUES (:title, :author, :year, :available)");
  $stmt->execute([
    ':title'=>trim($_POST['title'] ?? ''),
    ':author'=>trim($_POST['author'] ?? ''),
    ':year'=>($_POST['year'] ?? null) ?: null,
    ':available'=> isset($_POST['available']) ? 1 : 0
  ]);
  header("Location: /e_library/public/books.php?created=1"); exit;
}

if ($action === 'update') {
  $stmt = $pdo->prepare("UPDATE books SET title=:title, author=:author, `year`=:year, available=:available WHERE id=:id");
  $stmt->execute([
    ':title'=>trim($_POST['title'] ?? ''),
    ':author'=>trim($_POST['author'] ?? ''),
    ':year'=>($_POST['year'] ?? null) ?: null,
    ':available'=> isset($_POST['available']) ? 1 : 0,
    ':id'=> (int)$_POST['id']
  ]);
  header("Location: /e_library/public/books.php?updated=1"); exit;
}

if ($action === 'delete') {
  $stmt = $pdo->prepare("DELETE FROM books WHERE id=:id");
  $stmt->execute([':id'=>(int)$_POST['id']]);
  header("Location: /e_library/public/books.php?deleted=1"); exit;
}

$rows = $pdo->query("SELECT * FROM books ORDER BY created_at DESC")->fetchAll();
$editing = null;
if (isset($_GET['edit'])) {
  $stmt = $pdo->prepare("SELECT * FROM books WHERE id=:id");
  $stmt->execute([':id'=>(int)$_GET['edit']]);
  $editing = $stmt->fetch();
}
?>
<section class="card">
  <h2>Books</h2>
  <?php if (isset($_GET['created'])): ?><div class="badge">Inserted (INSERT)</div><?php endif; ?>
  <?php if (isset($_GET['updated'])): ?><div class="badge">Updated (UPDATE)</div><?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?><div class="badge">Deleted (DELETE)</div><?php endif; ?>
  <div class="flex">
    <form method="post" class="card needs-validation">
      <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
      <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>
      <h3><?= $editing ? 'Edit book' : 'Add new book' ?></h3>
      <label>Title</label>
      <input name="title" data-required="1" data-label="Title" value="<?= htmlspecialchars($editing['title'] ?? '') ?>">
      <label>Author</label>
      <input name="author" data-required="1" data-label="Author" value="<?= htmlspecialchars($editing['author'] ?? '') ?>">
      <label>Year</label>
      <input name="year" type="number" value="<?= htmlspecialchars($editing['year'] ?? '') ?>">
      <label style="display: inline-flex; align-items: center; gap: 6px;">
  <span>Available</span>
  <input type="checkbox" name="available" <?= isset($editing['available']) ? ((int)$editing['available'] ? 'checked' : '') : 'checked' ?>>
</label>

      <button><?= $editing ? 'Update' : 'Insert' ?></button>
      <?php if ($editing): ?><a href="/e_library/public/books.php">Cancel</a><?php endif; ?>
    </form>

    <div class="card">
      <h3>All books (SELECT)</h3>
      <table class="table">
        <thead><tr><th>Title</th><th>Author</th><th>Year</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['title']) ?></td>
              <td><?= htmlspecialchars($r['author']) ?></td>
              <td><?= htmlspecialchars($r['year'] ?? '') ?></td>
              <td><?= $r['available'] ? 'Available' : 'Borrowed' ?></td>
              <td>
                <a href="/e_library/public/books.php?edit=<?= (int)$r['id'] ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this book?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button>Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
