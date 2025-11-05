<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/authController.php';
$auth = new AuthController();
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $auth->register($_POST);
    if ($res['success']) {
        header('Location: login.php?registered=1');
        exit;
    } else {
        $message = $res['message'];
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Register</h2>
  <?php if($message): ?><div style="color:red"><?=$message?></div><?php endif; ?>
  <form method="post" action="/register.php">
    <label>Name</label><br>
    <input name="name" required><br>
    <label>Email</label><br>
    <input name="email" type="email" required><br>
    <label>Password</label><br>
    <input name="password" type="password" required><br>
    <label>Department</label><br>
    <input name="department"><br>
    <label>Gender</label><br>
    <select name="gender">
      <option value="">Prefer not to say</option>
      <option value="male">Male</option><option value="female">Female</option>
    </select><br><br>
    <button class="btn btn-primary" type="submit">Register</button>
  </form>
  <p class="muted">After registration an admin may verify you in production.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
