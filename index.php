<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Project directory';
$q = trim((string)($_GET['q'] ?? ''));
$date = trim((string)($_GET['start_date'] ?? ''));

$sql = "SELECT p.pid, p.title, p.start_date, p.short_description, p.phase,
               u.username
        FROM projects p JOIN users u ON p.uid = u.uid";
$conditions = [];
$params = [];
if ($q !== '') {
    $conditions[] = 'p.title LIKE :title';
    $params['title'] = '%' . $q . '%';
}
if ($date !== '' && valid_date($date)) {
    $conditions[] = 'p.start_date = :start_date';
    $params['start_date'] = $date;
}
if ($conditions) $sql .= ' WHERE ' . implode(' AND ', $conditions);
$sql .= ' ORDER BY p.start_date DESC, p.pid DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$projects = $stmt->fetchAll();

require 'includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">PROJECT DIRECTORY</p>
    <h1>Good work starts<br><span>with a clear plan.</span></h1>
    <p class="hero-text">Explore software projects, follow their progress, and keep every milestone moving.</p>
    <?php if (is_logged_in()): ?>
      <a class="button button-primary" href="add_project.php">Create a project</a>
    <?php else: ?>
      <a class="button button-primary" href="register.php">Get started</a>
    <?php endif; ?>
  </div>
  <div class="hero-panel">
    <div class="panel-top"><span class="live-dot"></span> PROJECT OVERVIEW</div>
    <div class="panel-number"><?= count($projects) ?><small> projects found</small></div>
    <div class="mini-bars"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <p class="muted">A central place to organise software delivery.</p>
  </div>
</section>

<section class="section-heading">
  <div><p class="eyebrow">DISCOVER</p><h2>All projects</h2></div>
  <span class="count-pill"><?= count($projects) ?> results</span>
</section>

<form class="search-bar" method="get" action="index.php">
  <label class="sr-only" for="q">Search project title</label>
  <input id="q" name="q" type="search" placeholder="Search by project title..." value="<?= e($q) ?>">
  <label class="sr-only" for="start_date">Start date</label>
  <input id="start_date" name="start_date" type="date" value="<?= e($date) ?>">
  <button class="button button-dark" type="submit">Search</button>
  <?php if ($q !== '' || $date !== ''): ?><a class="button button-light" href="index.php">Clear</a><?php endif; ?>
</form>

<div class="project-grid">
<?php foreach ($projects as $project): ?>
  <article class="project-card">
    <div class="card-top"><span class="project-icon"><?= e(strtoupper(substr($project['title'], 0, 1))) ?></span><span class="phase phase-<?= e($project['phase']) ?>"><?= e(ucfirst($project['phase'])) ?></span></div>
    <h3><?= e($project['title']) ?></h3>
    <p class="project-description"><?= e($project['short_description']) ?></p>
    <div class="card-meta"><span>START DATE</span><strong><?= e($project['start_date']) ?></strong></div>
    <div class="card-bottom"><span>Owner: <?= e($project['username']) ?></span><a href="project.php?id=<?= (int)$project['pid'] ?>">View details <span aria-hidden="true">→</span></a></div>
  </article>
<?php endforeach; ?>
</div>
<?php if (!$projects): ?><div class="empty-state"><h3>No projects found</h3><p>Try another title or start date, or clear your search.</p></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
