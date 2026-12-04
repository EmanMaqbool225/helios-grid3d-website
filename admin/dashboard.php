<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_slide') {
        $pdo->prepare("INSERT INTO hero_slides (title_en, title_ar, subtitle_en, subtitle_ar, metric_badge, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1, 1)")
            ->execute([
                trim($_POST['title_en']),
                trim($_POST['title_ar']),
                trim($_POST['subtitle_en']),
                trim($_POST['subtitle_ar']),
                trim($_POST['metric_badge'] ?? 'CLEAN ENERGY 3D'),
                trim($_POST['image_path'])
            ]);
        $flashMsg = 'Hero slide added successfully.';
    }
    if ($action === 'delete_slide') {
        $pdo->prepare("DELETE FROM hero_slides WHERE id = ?")->execute([(int)$_POST['slide_id']]);
        $flashMsg = 'Slide removed.';
    }
}

$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id DESC")->fetchAll();
$scenarios = $pdo->query("SELECT * FROM grid_scenarios ORDER BY id DESC LIMIT 15")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HELIOS 3D Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <div class="brand">
        <span class="brand-name"><strong>HELIOS 3D ADMIN</strong><small><?= htmlspecialchars($_SESSION['admin_name']) ?></small></span>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">Preview Site</a>
        <a href="logout.php" class="btn btn-ghost btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container-ultra" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="alert-success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <section class="helios-card">
      <h3 style="margin-bottom:1.25rem;">Manage Auto-Rotating Hero Slides (<?= count($slides) ?>)</h3>
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
        <form method="POST">
          <input type="hidden" name="action" value="add_slide" />
          <div class="form-group"><label>High-Res Image URL</label><input type="url" name="image_path" required placeholder="https://images.unsplash.com/..." /></div>
          <div class="form-group"><label>Metric Badge</label><input type="text" name="metric_badge" value="NET-ZERO MICROGRID" /></div>
          <div class="form-group"><label>Title (English)</label><input type="text" name="title_en" required /></div>
          <div class="form-group"><label>Title (Arabic)</label><input type="text" name="title_ar" dir="rtl" required /></div>
          <div class="form-group"><label>Subtitle (English)</label><textarea name="subtitle_en" rows="2"></textarea></div>
          <div class="form-group"><label>Subtitle (Arabic)</label><textarea name="subtitle_ar" dir="rtl" rows="2"></textarea></div>
          <button type="submit" class="btn btn-primary btn-block">Publish Slide</button>
        </form>

        <div style="display:flex; flex-direction:column; gap:0.85rem;">
          <?php foreach ($slides as $s): ?>
            <div style="display:flex; gap:0.85rem; background:var(--bg-page); padding:0.75rem; border-radius:10px; border:1px solid var(--border-subtle);">
              <img src="<?= htmlspecialchars($s['image_path']) ?>" style="width:120px; height:76px; object-fit:cover; border-radius:6px;" alt="" />
              <div style="flex:1;">
                <strong><?= htmlspecialchars($s['title_en']) ?></strong>
                <div style="font-size:0.8rem; color:#94a3b8;"><?= htmlspecialchars($s['title_ar']) ?></div>
                <form method="POST" onsubmit="return confirm('Delete?');">
                  <input type="hidden" name="action" value="delete_slide" />
                  <input type="hidden" name="slide_id" value="<?= (int)$s['id'] ?>" />
                  <button type="submit" style="background:none;border:none;color:#f87171;cursor:pointer;text-decoration:underline;font-size:0.82rem;">Delete</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
