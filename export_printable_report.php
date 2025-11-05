<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/controllers/reportController.php';
require_once __DIR__ . '/models/ElectionModel.php';

$eid = intval($_GET['election_id'] ?? 0);
if (!$eid) { header('Location: results.php'); exit; }

$rc = new ReportController();
$rows = $rc->electionSummary($eid);
$em = new ElectionModel();
$e = $em->find($eid);

$filename = 'results_election_'.$eid.'_'.date('Ymd_His').'.csv';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="'.$filename.'";');

$out = fopen('php://output','w');
fputcsv($out, ['Election', $e['title']]);
fputcsv($out, ['Candidate','Votes']);
foreach($rows as $r){
    fputcsv($out, [$r['name'], $r['count']]);
}
fclose($out);
exit;
