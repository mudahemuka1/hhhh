<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_timeout.php';
require_once __DIR__ . '/includes/auth_check.php';
if ($_SESSION['user_role'] !== 'admin') { header('HTTP/1.1 403 Forbidden'); exit; }

require_once __DIR__ . '/models/CandidateModel.php';
require_once __DIR__ . '/models/AuditModel.php';

$cm = new CandidateModel(); $aud = new AuditModel();
$election_id = intval($_GET['election_id'] ?? 0);
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $manifesto = htmlspecialchars($_POST['manifesto']);
    // handle photo upload
    $photo_path = null;
    if (!empty($_FILES['photo']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        if (!in_array($_FILES['photo']['type'], $allowed)) {
            $msg = "Invalid image type";
        } else {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $fname = 'uploads/candidate_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            if (!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0755, true);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__.'/'.$fname)) {
                $photo_path = '/'.$fname;
            } else $msg = "Upload failed";
        }
    }
    if (!$msg) {
        $cid = $cm->create($election_id, $user_id, $manifesto, $photo_path, null);
        if ($cid) {
            $aud->log($_SESSION['user_id'],'create_candidate','candidates',$cid);
            header('Location: /candidates.php?election_id='.$election_id);
            exit;
        } else $msg = "DB insert failed";
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <h2>Add Candidate</h2>
  <?php if($msg): ?><div style="color:red"><?=$msg?></div><?php endif; ?>
  <form method="post" action="/candidate_create.php?election_id=<?=$election_id?>" enctype="multipart/form-data">
    <label>User ID (must exist)</label><br>
    <input name="user_id" required><br>
    <label>Manifesto</label><br>
    <textarea name="manifesto"></textarea><br>
    <label>Photo (jpg/png/gif)</label><br>
    <input type="file" name="photo" accept="image/*" onchange="preview(event)"><br>
    <img id="preview" style="max-height:120px; display:none; margin-top:8px;"><br><br>
    <button class="btn btn-primary" type="submit">Add Candidate</button>
  </form>
</div>

<script>
function preview(e){
  const img = document.getElementById('preview');
  const file = e.target.files[0];
  if (!file) { img.style.display='none'; return; }
  img.src = URL.createObjectURL(file);
  img.style.display = 'block';
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
