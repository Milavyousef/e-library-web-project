<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  if (!$name) $errors[] = "Name is required";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
  if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
  if ($password !== $confirm) $errors[] = "Passwords do not match";

  if (!$errors) {
    try {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users(name, email, password_hash) VALUES (:name, :email, :hash)");
      $stmt->execute([':name'=>$name, ':email'=>$email, ':hash'=>$hash]);
      header("Location: /e_library/public/login.php?registered=1");
      exit;
    } catch (PDOException $e) {
      $errors[] = "Email already exists";
    }
  }
}
?>
<section class="card">
  <h2>Create account</h2>
  <?php if ($errors): ?>
    <div class="card" style="background:#fff8f0;border-color:#fed7aa;">
      <strong>Fix the following:</strong>
      <ul><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" class="needs-validation">
    <label>Name</label>
    <input name="name" data-required="1" data-label="Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    <label>Email</label>
    <input type="email" name="email" data-required="1" data-label="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label>Password</label>
    <input type="password" name="password" data-required="1" data-label="Password">
    <label>Confirm Password</label>
    <input type="password" name="confirm_password" data-required="1" data-label="Confirm Password">
    <button>Create account</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
