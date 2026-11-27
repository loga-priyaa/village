<?php
require 'config.php'; require_admin();
$pageTitle = 'Dashboard';
$total = (int)$pdo->query("SELECT COUNT(*) FROM households")->fetchColumn();
$families = (int)$pdo->query("SELECT COUNT(DISTINCT family_id) FROM households")->fetchColumn();
$surveys = (int)$pdo->query("SELECT COUNT(*) FROM surveys")->fetchColumn();
$recent = $pdo->query("SELECT id, full_name, village, ward, created_at FROM households ORDER BY id DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<section class="welcome">
 <div><p class="eyebrow">VILLAGE ADMINISTRATION</p><h1>Good morning, <?= e($_SESSION['admin_name'] ?? 'Administrator') ?>.</h1><p class="muted">A clear view of household records and community survey activity.</p></div>
 <a class="btn btn-primary" href="households.php?action=add">+ Register household</a>
</section>
<section class="stats">
 <article class="stat"><span class="stat-icon">⌂</span><p>Total residents</p><strong><?= $total ?></strong><small>Registered household members</small></article>
 <article class="stat"><span class="stat-icon">▦</span><p>Families</p><strong><?= $families ?></strong><small>Distinct family records</small></article>
 <article class="stat"><span class="stat-icon">✓</span><p>Survey entries</p><strong><?= $surveys ?></strong><small>Submitted survey responses</small></article>
</section>
<section class="panel">
 <div class="panel-head"><div><p class="eyebrow">LATEST ACTIVITY</p><h2>Recently registered residents</h2></div><a class="text-link" href="households.php">View all →</a></div>
 <?php if (!$recent): ?><div class="empty"><div class="empty-icon">⌂</div><h3>No residents yet</h3><p>Add the first household to begin building your village directory.</p><a class="btn btn-primary" href="households.php?action=add">Add household</a></div>
 <?php else: ?><div class="table-wrap"><table><thead><tr><th>Name</th><th>Village</th><th>Ward</th><th>Registered</th><th></th></tr></thead><tbody>
 <?php foreach($recent as $r): ?><tr><td><strong><?= e($r['full_name']) ?></strong></td><td><?= e($r['village']) ?></td><td><?= e($r['ward']) ?></td><td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td><td><a class="text-link" href="households.php?action=edit&id=<?= (int)$r['id'] ?>">Edit</a></td></tr><?php endforeach; ?>
 </tbody></table></div><?php endif; ?>
</section>
<section class="quick-grid"><a class="quick-card" href="households.php"><span>01</span><div><h3>Household directory</h3><p>Register, search and manage resident information.</p></div><b>→</b></a><a class="quick-card" href="surveys.php"><span>02</span><div><h3>Community surveys</h3><p>Record and review village survey responses.</p></div><b>→</b></a><a class="quick-card" href="export.php"><span>03</span><div><h3>Export records</h3><p>Download household records as a CSV file.</p></div><b>→</b></a></section>
<?php require 'includes/footer.php'; ?>
