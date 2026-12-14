<?php
// Handles the form submission and displays a formatted confirmation page.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function clean($v) { return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }

$data = [
    'fullname'      => clean($_POST['fullname'] ?? ''),
    'email'         => trim($_POST['email'] ?? ''),
    'phone'         => trim($_POST['phone'] ?? ''),
    'dob'           => trim($_POST['dob'] ?? ''),
    'gender'        => clean($_POST['gender'] ?? ''),
    'address'       => clean($_POST['address'] ?? ''),
    'city'          => clean($_POST['city'] ?? ''),
    'state'         => clean($_POST['state'] ?? ''),
    'pincode'       => trim($_POST['pincode'] ?? ''),
    'course'        => clean($_POST['course'] ?? ''),
    'qualification' => clean($_POST['qualification'] ?? ''),
    'percentage'    => trim($_POST['percentage'] ?? ''),
    'statement'     => clean($_POST['statement'] ?? ''),
    'declare'       => $_POST['declare'] ?? '',
];
$skills = isset($_POST['skills']) && is_array($_POST['skills']) ? array_map('clean', $_POST['skills']) : [];

// ---- Server-side validation ----
$errors = [];
if ($data['fullname'] === '' || !preg_match("/^[A-Za-z .'-]{3,60}$/", html_entity_decode($data['fullname']))) $errors[] = 'Enter a valid full name (letters only, 3-60 chars).';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) $errors[] = 'Enter a valid 10-digit Indian mobile number.';
$d = DateTime::createFromFormat('Y-m-d', $data['dob']);
if (!$d || $d > new DateTime()) $errors[] = 'Enter a valid date of birth.';
if (!in_array($data['gender'], ['Male', 'Female', 'Other'])) $errors[] = 'Select a gender.';
if ($data['address'] === '' || $data['city'] === '' || $data['state'] === '') $errors[] = 'Complete the address section.';
if (!preg_match('/^[0-9]{6}$/', $data['pincode'])) $errors[] = 'PIN code must be 6 digits.';
if ($data['course'] === '' || $data['qualification'] === '') $errors[] = 'Select course and qualification.';
if (!is_numeric($data['percentage']) || $data['percentage'] < 0 || $data['percentage'] > 100) $errors[] = 'Percentage must be between 0 and 100.';
if (strlen($data['statement']) < 20) $errors[] = 'Statement of purpose must be at least 20 characters.';
if ($data['declare'] !== 'yes') $errors[] = 'You must accept the declaration.';

$email = htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8');
$appId = 'APP' . date('Ymd') . strtoupper(substr(md5($data['email'] . microtime()), 0, 6));
$age   = (!$errors && $d) ? $d->diff(new DateTime())->y : '';

// ---- Save the submission (JSON file) ----
if (!$errors) {
    $record = [
        'id' => $appId, 'submitted_at' => date('Y-m-d H:i:s'),
        'fullname' => html_entity_decode($data['fullname']), 'email' => $data['email'],
        'phone' => $data['phone'], 'dob' => $data['dob'], 'gender' => $data['gender'],
        'address' => html_entity_decode($data['address']), 'city' => html_entity_decode($data['city']),
        'state' => $data['state'], 'pincode' => $data['pincode'], 'course' => html_entity_decode($data['course']),
        'qualification' => html_entity_decode($data['qualification']), 'percentage' => $data['percentage'],
        'skills' => implode(', ', array_map('html_entity_decode', $skills)),
        'statement' => html_entity_decode($data['statement']),
    ];
    $file = __DIR__ . '/data/submissions.json';
    $fp = @fopen($file, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $all = json_decode(stream_get_contents($fp), true) ?: [];
        $all[] = $record;
        ftruncate($fp, 0); rewind($fp);
        fwrite($fp, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($fp); flock($fp, LOCK_UN);
    }
    if ($fp) fclose($fp);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $errors ? 'Submission Failed' : 'Application Submitted' ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
<?php if ($errors): ?>
  <header class="hero error-hero"><h1>Submission Failed</h1><p>Please fix the following and try again.</p></header>
  <div class="card">
    <ul class="err-list"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
    <a class="btn primary" href="javascript:history.back()">&larr; Go Back</a>
  </div>
<?php else: ?>
  <header class="hero success-hero">
    <div class="tick">&#10003;</div>
    <h1>Application Submitted Successfully</h1>
    <p>Thank you, <strong><?= $data['fullname'] ?></strong>. Your details are shown below.</p>
  </header>
  <div class="card" id="printArea">
    <div class="meta">
      <span><strong>Application ID:</strong> <?= $appId ?></span>
      <span><strong>Submitted on:</strong> <?= date('d M Y, h:i A') ?></span>
    </div>
    <table class="result">
      <tr class="sec"><th colspan="2">Personal Details</th></tr>
      <tr><td>Full Name</td><td><?= $data['fullname'] ?></td></tr>
      <tr><td>Email</td><td><?= $email ?></td></tr>
      <tr><td>Phone</td><td>+91 <?= htmlspecialchars($data['phone']) ?></td></tr>
      <tr><td>Date of Birth</td><td><?= $d->format('d M Y') ?> (Age: <?= $age ?>)</td></tr>
      <tr><td>Gender</td><td><?= $data['gender'] ?></td></tr>
      <tr class="sec"><th colspan="2">Address</th></tr>
      <tr><td>Address</td><td><?= nl2br($data['address']) ?></td></tr>
      <tr><td>City / State</td><td><?= $data['city'] ?>, <?= $data['state'] ?></td></tr>
      <tr><td>PIN Code</td><td><?= htmlspecialchars($data['pincode']) ?></td></tr>
      <tr class="sec"><th colspan="2">Application Details</th></tr>
      <tr><td>Applying For</td><td><?= $data['course'] ?></td></tr>
      <tr><td>Last Qualification</td><td><?= $data['qualification'] ?></td></tr>
      <tr><td>Percentage</td><td><?= number_format((float)$data['percentage'], 2) ?>%</td></tr>
      <tr><td>Skills / Interests</td><td><?= $skills ? implode(', ', $skills) : 'Not specified' ?></td></tr>
      <tr><td>Statement of Purpose</td><td><?= nl2br($data['statement']) ?></td></tr>
    </table>
  </div>
  <div class="actions center no-print">
    <button class="btn primary" onclick="window.print()">Print</button>
    <a class="btn" href="index.php">New Application</a>
  </div>
<?php endif; ?>
</div>
</body>
</html>
