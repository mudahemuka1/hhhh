<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/models/CandidateModel.php';
require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/models/AuditModel.php';

$cm = new CandidateModel(); $em = new ElectionModel(); $aud = new AuditModel();
$election_id = intval($_GET['election_id'] ?? 0);
$election = $election_id ? $em->find($election_id) : null;
$candidates = [];
if ($election) $candidates = $cm->allByElection($election_id);

include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Candidates <?= $election ? 'for '.htmlspecialchars($election['title']) : '' ?></h2>
  <?php if($election): ?>
    <a class="btn btn-primary" href="/candidate_create.php?election_id=<?=$election_id?>">Add Candidate</a>
    <table>
      <thead><tr><th>Name</th><th>Manifesto</th><th>Photo</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($candidates as $c): ?>
          <tr>
            <td><?=htmlspecialchars($c['name'])?></td>
            <td><?=nl2br(htmlspecialchars($c['manifesto']))?></td>
            <td><?php if($c['photo_url']): ?><img src="<?=htmlspecialchars($c['photo_url'])?>" alt="photo" style="height:60px"><?php endif;?></td>
            <td><a class="btn" href="/candidate_edit.php?id=<?=$c['cand_id']?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="muted">Select an election from the dashboard to manage candidates.</p>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
