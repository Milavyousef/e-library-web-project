<?php require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/db.php'; ?>
<section class="card">
  <h2>Welcome to your won E-Library 💙</h2>
  <p> “Find, save, and enjoy your favorite books anytime 📖”</p>
  <p>Search books by title or author.</p>
  <form method="get" action="/e_library/public/index.php" class="search">
    <input type="text" name="q" placeholder="Search books..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button>Search</button>
  </form>
</section>

<?php
$q = trim($_GET['q'] ?? '');
$sql = "SELECT id, title, author, `year`, available FROM books";
$params = [];
if ($q !== '') {
  $sql .= " WHERE title LIKE :q OR author LIKE :q";
  $params[':q'] = "%$q%";
}
$sql .= " ORDER BY created_at DESC LIMIT 50";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<section class="card">
  <h3>Results <span class="badge"><?= count($rows) ?></span></h3>
  <table class="table">
    <thead><tr><th>Title</th><th>Author</th><th>Year</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['author']) ?></td>
        <td><?= htmlspecialchars($r['year'] ?? '') ?></td>
        <td><?= $r['available'] ? 'Available' : 'Borrowed' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
