<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$stmt = $pdo->prepare('SELECT pid, title, start_date, end_date, phase FROM projects WHERE uid = ? ORDER BY pid DESC');
$stmt->execute([$_SESSION['uid']]);
$projects = $stmt->fetchAll();
$pageTitle = 'My dashboard';
require 'includes/header.php';
?>
<section class="dashboard-heading"><div><p class="eyebrow">PERSONAL WORKSPACE</p><h1>Hello, <?= e($_SESSION['username']) ?>.</h1><p class="muted">Manage the projects you own.</p></div><a class="button button-primary" href="add_project.php">+ Add project</a></section>
<div class="table-card"><div class="table-title"><h2>My projects</h2><span class="count-pill"><?= count($projects) ?> projects</span></div>
<?php if ($projects): ?>
<div class="table-scroll"><table class="data-table"><thead><tr><th>Project</th><th>Start</th><th>End</th><th>Phase</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($projects as $p): ?><tr><td><strong><?= e($p['title']) ?></strong></td><td><?= e($p['start_date']) ?></td><td><?= e($p['end_date']) ?></td><td><span class="phase phase-<?= e($p['phase']) ?>"><?= e(ucfirst($p['phase'])) ?></span></td><td><a href="project.php?id=<?= (int)$p['pid'] ?>">View</a> · <a href="edit_project.php?id=<?= (int)$p['pid'] ?>">Edit</a></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php else: ?><div class="empty-state"><h3>Your workspace is ready</h3><p>You have not added a project yet.</p><a class="button button-primary" href="add_project.php">Create your first project</a></div><?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
