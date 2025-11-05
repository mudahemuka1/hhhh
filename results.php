<?php
// results.php - admin only, shows candidates and counts
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
if ($_SESSION['user_role'] !== 'admin') { header('HTTP/1.1 403 Forbidden'); exit; }

require_once __DIR__ . '/models/ElectionModel.php';
require_once __DIR__ . '/controllers/reportController.php';

$em = new ElectionModel();
$rc = new ReportController();
$elections = $em->all();
$selected = intval($_GET['election_id'] ?? 0);
$data = null;
if ($selected) $data = $rc->electionSummary($selected);

include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Results & Reports</h2>
  <form method="get" action="/results.php">
    <label>Select Election</label>
    <select name="election_id" onchange="this.form.submit()">
      <option value="">-- choose --</option>
      <?php foreach($elections as $e): ?>
        <option value="<?=$e['election_id']?>" <?=$selected==$e['election_id']?'selected':''?>><?=htmlspecialchars($e['title'])?></option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php if($data): ?>
    <h3>Summary</h3>
    <table>
      <thead><tr><th>Candidate</th><th>Votes</th></tr></thead>
      <tbody>
        <?php foreach($data as $row): ?>
          <tr>
            <td><?=htmlspecialchars($row['name'])?></td>
            <td><?=intval($row['count'])?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p>
      <a class="btn" href="/export_csv.php?election_id=<?=$selected?>">Export CSV</a>
      <a class="btn" href="/export_printable_report.php?election_id=<?=$selected?>" target="_blank">Printable Report (PDF via Print)</a>
    </p>
    <h4>Chart Data (JSON)</h4>
    <pre id="chartjson"><?=htmlspecialchars(json_encode($data))?></pre>
    <p class="muted">Use this JSON in your React/Recharts frontend to build charts.</p>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
