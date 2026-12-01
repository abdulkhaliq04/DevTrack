<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Project not found.'); }
$stmt = $pdo->prepare('SELECT * FROM projects WHERE pid = ? AND uid = ?');
$stmt->execute([$id, $_SESSION['uid']]);
$project = $stmt->fetch();
if (!$project) { http_response_code(403); exit('You are not authorised to edit this project.'); }

$values = $project;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['title','short_description','start_date','end_date','phase'] as $key) {
        $values[$key] = trim((string)($_POST[$key] ?? ''));
    }
    if ($values['title'] === '' || strlen($values['title']) > 150) $errors[] = 'Enter a project title of up to 150 characters.';
    if ($values['short_description'] === '' || strlen($values['short_description']) > 500) $errors[] = 'Enter a short description of up to 500 characters.';
    if (!valid_date($values['start_date']) || !valid_date($values['end_date'])) $errors[] = 'Choose valid dates.';
    elseif ($values['end_date'] < $values['start_date']) $errors[] = 'End date cannot be before start date.';
    if (!valid_phase($values['phase'])) $errors[] = 'Choose a valid phase.';

    if (!$errors) {
        // Ownership is included in the UPDATE itself, not only checked on page load.
        $update = $pdo->prepare('UPDATE projects SET title=?, start_date=?, end_date=?, short_description=?, phase=? WHERE pid=? AND uid=?');
        $update->execute([$values['title'],$values['start_date'],$values['end_date'],$values['short_description'],$values['phase'],$id,$_SESSION['uid']]);
        flash('Project updated successfully.');
        header('Location: dashboard.php');
        exit;
    }
}
$pageTitle = 'Edit project';
require 'includes/header.php';
?>
<section class="form-narrow"><a class="back-link" href="dashboard.php">← Back to dashboard</a><div class="form-card form-card-wide"><p class="eyebrow">PROJECT SETTINGS</p><h1>Edit project</h1><p class="form-subtitle">Changes apply to your project only.</p>
<form method="post"><?php require 'includes/project_form.php'; ?><div class="form-actions"><a class="button button-light" href="dashboard.php">Cancel</a><button class="button button-primary" type="submit">Update project</button></div></form></div></section>
<?php require 'includes/footer.php'; ?>
