<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/models/CandidateModel.php';
require_once __DIR__ . '/controllers/voteController.php';
require_once __DIR__ . '/models/AuditModel.php';

$electionModel = new ElectionModel();
$candModel = new CandidateModel();
$voteController = new VoteController();
$audit = new AuditModel();

$eid = intval($_GET['election_id'] ?? 0);
$election = $electionModel->find($eid);
if (!$election) { header('Location: dashboard.php'); exit; }

$candidates = $candModel->allByElection($eid);
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['candidate_id'])) {
    $candidate_id = intval($_POST['candidate_id']);
    $res = $voteController->cast($eid, $_SESSION['user_id'], $candidate_id);
    if ($res['success']) {
        $msg = "Vote submitted successfully.";
    } else {
        $msg = "Error: " . htmlspecialchars($res['message']);
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Vote: <?=htmlspecialchars($election['title'])?></h2>
  <p class="muted"><?=htmlspecialchars($election['description'])?></p>
  <?php if($msg): ?><div style="color:green"><?=$msg?></div><?php endif; ?>
  <?php if($election['status'] !== 'active'): ?>
    <div style="color:red">Election is not active. Status: <?=htmlspecialchars($election['status'])?></div>
  <?php else: ?>
    <form method="post" onsubmit="return confirm('Submit your vote? This cannot be changed.');">
      <?php foreach($candidates as $c): ?>
        <div style="border:1px solid #eee; padding:8px; margin:6px 0;">
          <label>
            <input type="radio" name="candidate_id" value="<?=$c['cand_id']?>" required>
            <strong><?=htmlspecialchars($c['name'])?></strong>
          </label>
          <div class="muted"><?=nl2br(htmlspecialchars($c['manifesto']))?></div>
          <?php if($c['photo_url']): ?><img src="<?=htmlspecialchars($c['photo_url'])?>" style="height:80px"><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-primary" type="submit">Cast Vote</button>
    </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
