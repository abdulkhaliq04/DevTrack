<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$errors = [];
$values = ['title'=>'','short_description'=>'','start_date'=>'','end_date'=>'','phase'=>'design'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $default) $values[$key] = trim((string)($_POST[$key] ?? $default));
    if ($values['title'] === '' || strlen($values['title']) > 150) $errors[] = 'Enter a project title of up to 150 characters.';
    if ($values['short_description'] === '' || strlen($values['short_description']) > 500) $errors[] = 'Enter a short description of up to 500 characters.';
    if (!valid_date($values['start_date']) || !valid_date($values['end_date'])) $errors[] = 'Choose valid start and end dates.';
    elseif ($values['end_date'] < $values['start_date']) $errors[] = 'End date cannot be before the start date.';
    if (!valid_phase($values['phase'])) $errors[] = 'Choose a valid project phase.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO projects (title, start_date, end_date, short_description, phase, uid) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$values['title'],$values['start_date'],$values['end_date'],$values['short_description'],$values['phase'],$_SESSION['uid']]);
        flash('Project created successfully.');
        header('Location: dashboard.php');
        exit;
    }
}
$pageTitle = 'Add project';
require 'includes/header.php';
?>
<section class="form-narrow"><a class="back-link" href="dashboard.php">← Back to dashboard</a><div class="form-card form-card-wide"><p class="eyebrow">NEW WORK</p><h1>Add a project</h1><p class="form-subtitle">Add the project information to your workspace.</p>
<form method="post"><?php require 'includes/project_form.php'; ?><div class="form-actions"><a class="button button-light" href="dashboard.php">Cancel</a><button class="button button-primary" type="submit">Save project</button></div></form></div></section>
<?php require 'includes/footer.php'; ?>
