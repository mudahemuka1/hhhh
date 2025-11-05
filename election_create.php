<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
if ($_SESSION['user_role'] !== 'admin') { header('HTTP/1.1 403 Forbidden'); exit; }

require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/models/AuditModel.php';
$em = new ElectionModel();
$audit = new AuditModel();
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $desc = htmlspecialchars(trim($_POST['description']));
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    if (strtotime($start) === false || strtotime($end) === false) {
        $msg = "Invalid dates";
    } else {
        $id = $em->create($title,$desc,$start,$end);
        if ($id) {
            $audit->log($_SESSION['user_id'], 'create_election', 'elections', $id);
            header('Location: elections.php');
            exit;
        } else $msg = "Failed to create election";
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Create Election</h2>
  <?php if($msg): ?><div style="color:red"><?=$msg?></div><?php endif; ?>
  <form method="post" action="/election_create.php">
    <label>Title</label><br><input name="title" required><br>
    <label>Description</label><br><textarea name="description"></textarea><br>
    <label>Start Date (YYYY-MM-DD HH:MM:SS)</label><br><input name="start_date" required placeholder="2025-11-01 09:00:00"><br>
    <label>End Date (YYYY-MM-DD HH:MM:SS)</label><br><input name="end_date" required placeholder="2025-11-02 17:00:00"><br><br>
    <button class="btn btn-primary" type="submit">Create</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
