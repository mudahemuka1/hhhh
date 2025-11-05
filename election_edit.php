<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
if ($_SESSION['user_role'] !== 'admin') { header('HTTP/1.1 403 Forbidden'); exit; }

require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/models/AuditModel.php';
$em = new ElectionModel(); $audit = new AuditModel();
$id = intval($_GET['id'] ?? 0);
$e = $em->find($id);
if (!$e) { header('Location: elections.php'); exit; }
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $desc = htmlspecialchars(trim($_POST['description']));
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $status = $_POST['status'];
    if ($em->update($id,$title,$desc,$start,$end,$status)) {
        $audit->log($_SESSION['user_id'],'update_election','elections',$id);
        header('Location: elections.php');
        exit;
    } else $msg = "Update failed";
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Edit Election</h2>
  <?php if($msg): ?><div style="color:red"><?=$msg?></div><?php endif; ?>
  <form method="post" action="/election_edit.php?id=<?=$id?>">
    <label>Title</label><br><input name="title" value="<?=htmlspecialchars($e['title'])?>" required><br>
    <label>Description</label><br><textarea name="description"><?=htmlspecialchars($e['description'])?></textarea><br>
    <label>Start Date</label><br><input name="start_date" value="<?=$e['start_date']?>" required><br>
    <label>End Date</label><br><input name="end_date" value="<?=$e['end_date']?>" required><br>
    <label>Status</label><br>
    <select name="status">
      <option value="upcoming" <?=$e['status']=='upcoming'?'selected':''?>>Upcoming</option>
      <option value="active" <?=$e['status']=='active'?'selected':''?>>Active</option>
      <option value="closed" <?=$e['status']=='closed'?'selected':''?>>Closed</option>
    </select><br><br>
    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-danger" href="/elections.php">Cancel</a>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
