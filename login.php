<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
  $stmt->execute([':email'=>$email]);
  $user = $stmt->fetch();
  if (!$user || !password_verify($password, $user['password_hash'])) {
    $errors[] = "Invalid email or password";
  } else {
    $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
    $next = $_GET['next'] ?? '/e_library/public/index.php';
    header("Location: " . $next);
    exit;
  }
}
?>
<section class="card">
  <h2>Sign in</h2>
  <?php if (isset($_GET['registered'])): ?>
    <div class="card" style="background:#ecfeff;border-color:#67e8f9;">Registration successful. Please login.</div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="card" style="background:#fff8f0;border-color:#fed7aa;">
      <ul><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" class="needs-validation">
    <label>Email</label>
    <input type="email" name="email" data-required="1" data-label="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label>Password</label>
    <input type="password" name="password" data-required="1" data-label="Password">
    <button>Login</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
