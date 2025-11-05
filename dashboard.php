<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/models/VoteModel.php';

$electionModel = new ElectionModel();
$voteModel = new VoteModel();
$electionModel->updateStatusBasedOnDates();
$all = $electionModel->all();
include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Dashboard</h2>
  <p class="muted">Role: <?=htmlspecialchars($_SESSION['user_role'])?></p>
  <?php if($_SESSION['user_role'] === 'admin'): ?>
    <p><a class="btn btn-primary" href="/election_create.php">Add New Election</a>
    <a class="btn" href="/elections.php">Manage Elections</a>
    <a class="btn" href="/candidates.php">Manage Candidates</a>
    <a class="btn" href="/results.php">Results & Reports</a></p>
  <?php else: ?>
    <p><a class="btn" href="/elections.php">View Elections</a></p>
  <?php endif; ?>

  <h3>Latest Elections</h3>
  <table>
    <thead><tr><th>Title</th><th>Start</th><th>End</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($all as $e): ?>
      <tr>
        <td><?=htmlspecialchars($e['title'])?></td>
        <td><?=htmlspecialchars($e['start_date'])?></td>
        <td><?=htmlspecialchars($e['end_date'])?></td>
        <td><?=htmlspecialchars($e['status'])?></td>
        <td>
          <a class="btn" href="/election_edit.php?id=<?=$e['election_id']?>">Edit</a>
          <a class="btn" href="/candidates.php?election_id=<?=$e['election_id']?>">Candidates</a>
          <?php if($_SESSION['user_role'] !== 'admin'): ?>
            <a class="btn btn-primary" href="/vote.php?election_id=<?=$e['election_id']?>">Vote</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
