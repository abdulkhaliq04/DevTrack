<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Project not found.'); }

$stmt = $pdo->prepare("SELECT p.*, u.username, u.email FROM projects p JOIN users u ON p.uid=u.uid WHERE p.pid=?");
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) { http_response_code(404); exit('Project not found.'); }

$pageTitle = $project['title'];
require 'includes/header.php';
?>
<a class="back-link" href="index.php">← Back to projects</a>
<section class="detail-card">
  <div class="detail-heading"><div><p class="eyebrow">PROJECT DETAILS</p><h1><?= e($project['title']) ?></h1></div><span class="phase phase-<?= e($project['phase']) ?>"><?= e(ucfirst($project['phase'])) ?></span></div>
  <p class="detail-description"><?= e($project['short_description']) ?></p>
  <div class="detail-facts">
    <div><span>Start date</span><strong><?= e($project['start_date']) ?></strong></div>
    <div><span>End date</span><strong><?= e($project['end_date']) ?></strong></div>
    <div><span>Project owner</span><strong><?= e($project['username']) ?></strong></div>
    <div><span>Contact email</span><strong><a href="mailto:<?= e($project['email']) ?>"><?= e($project['email']) ?></a></strong></div>
  </div>
  <?php if (is_logged_in() && (int)$_SESSION['uid'] === (int)$project['uid']): ?>
    <a class="button button-primary" href="edit_project.php?id=<?= (int)$project['pid'] ?>">Edit your project</a>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
