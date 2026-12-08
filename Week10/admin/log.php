<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin']);
$rows = q("SELECT l.*, u.username FROM audit_log l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.id DESC LIMIT 200")->fetchAll();
page_header('Log Aktivitas', true); ?>
<h2>Log Aktivitas (200 terakhir)</h2>
<div class="wrap"><table><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Detail</th><th>IP</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['waktu']) ?></td><td><?= e($r['username'] ?? '-') ?></td><td><?= e($r['aksi']) ?></td><td><?= e($r['detail']) ?></td><td><?= e($r['ip']) ?></td></tr><?php endforeach; ?></table></div>
<?php page_footer();
