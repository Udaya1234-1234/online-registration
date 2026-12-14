<?php
session_start();
// Change this password (or set the ADMIN_PASSWORD environment variable on the cloud host)
$PASSWORD = getenv('ADMIN_PASSWORD') ?: 'admin123';

if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if (isset($_POST['password'])) {
    if (hash_equals($PASSWORD, $_POST['password'])) { $_SESSION['admin'] = true; header('Location: admin.php'); exit; }
    $loginError = 'Incorrect password.';
}
$loggedIn = !empty($_SESSION['admin']);

$file = __DIR__ . '/data/submissions.json';
$rows = $loggedIn && file_exists($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];

// CSV download
if ($loggedIn && isset($_GET['csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="submissions.csv"');
    $out = fopen('php://output', 'w');
    if ($rows) fputcsv($out, array_keys($rows[0]));
    foreach ($rows as $r) fputcsv($out, $r);
    exit;
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Submissions</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>.wrapper.wide{max-width:1200px}.scroll{overflow-x:auto}table.result td:first-child{width:auto;font-weight:400;background:none}
table.result th{background:#eef2ff;color:#4f46e5;white-space:nowrap}input.search{max-width:320px;margin-bottom:12px}</style>
</head><body>
<div class="wrapper wide">
<?php if (!$loggedIn): ?>
  <header class="hero"><h1>Admin Login</h1></header>
  <form method="POST" style="max-width:380px;margin:auto">
    <div class="field"><label>Password</label><input type="password" name="password" autofocus></div>
    <?php if (!empty($loginError)) echo '<small class="error" style="display:block;margin-bottom:8px">'.h($loginError).'</small>'; ?>
    <button class="btn primary" type="submit">Login</button>
  </form>
<?php else: ?>
  <header class="hero"><h1>All Submissions (<?= count($rows) ?>)</h1></header>
  <div class="card">
    <div class="actions" style="margin-bottom:12px">
      <a class="btn primary" href="admin.php?csv=1">Download CSV</a>
      <a class="btn" href="admin.php?logout=1">Logout</a>
    </div>
    <input class="search" id="search" type="text" placeholder="Search...">
    <div class="scroll">
    <table class="result" id="tbl">
      <tr><th>#</th><th>App ID</th><th>Submitted</th><th>Name</th><th>Email</th><th>Phone</th><th>DOB</th><th>Gender</th><th>City</th><th>State</th><th>Course</th><th>Qualification</th><th>%</th><th>Skills</th></tr>
      <?php foreach ($rows as $i => $r): ?>
      <tr><td><?= $i+1 ?></td><td><?= h($r['id']) ?></td><td><?= h($r['submitted_at']) ?></td><td><?= h($r['fullname']) ?></td>
      <td><?= h($r['email']) ?></td><td><?= h($r['phone']) ?></td><td><?= h($r['dob']) ?></td><td><?= h($r['gender']) ?></td>
      <td><?= h($r['city']) ?></td><td><?= h($r['state']) ?></td><td><?= h($r['course']) ?></td><td><?= h($r['qualification']) ?></td>
      <td><?= h($r['percentage']) ?></td><td><?= h($r['skills']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="14">No submissions yet.</td></tr><?php endif; ?>
    </table></div>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>$('#search').on('input',function(){var q=this.value.toLowerCase();$('#tbl tr').slice(1).each(function(){$(this).toggle($(this).text().toLowerCase().indexOf(q)>-1);});});</script>
<?php endif; ?>
</div></body></html>
