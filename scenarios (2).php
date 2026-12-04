<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('Saved Smart City Grid Scenarios | HELIOS 3D', 'السيناريوهات المحفوظة | HELIOS 3D');
$scenarios = $pdo->query("SELECT * FROM grid_scenarios ORDER BY updated_at DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('CLOUD SCENARIO REPOSITORY', 'مستودع المخططات') ?></span>
        <h1><?= t('Saved 3D Smart City Grid Topologies', 'مخططات المدن الذكية المحفوظة') ?> (<?= count($scenarios) ?>)</h1>
      </div>
      <a href="simulator.php" class="btn btn-primary">+ <?= t('New 3D Simulation', 'محاكاة جديدة') ?></a>
    </div>

    <div class="bento-grid-3">
      <?php foreach ($scenarios as $s): ?>
        <article class="helios-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
            <span class="telemetry-pill" style="margin:0;" dir="ltr"><?= htmlspecialchars($s['scenario_code']) ?></span>
            <small style="color:var(--text-muted);"><?= htmlspecialchars(date('Y-m-d', strtotime($s['updated_at']))) ?></small>
          </div>
          <h3><?= htmlspecialchars($s['city_name']) ?></h3>
          <div style="font-size:0.86rem; color:var(--text-mist); margin:0.65rem 0;">
            <div><?= t('Generation vs Demand:', 'التوليد مقابل الحمل:') ?> <strong style="color:#10b981;"><?= $s['generated_mw'] ?> MW</strong> / <?= $s['city_demand_mw'] ?> MW</div>
            <div><?= t('Infrastructure:', 'البنية التحتية:') ?> <?= (int)$s['wind_turbines'] ?> Turbines • <?= (int)$s['solar_arrays'] ?> Solar • <?= (int)$s['battery_banks'] ?> Storage</div>
            <div><?= t('Annual CO₂ Offset:', 'خفض الكربون:') ?> <strong style="color:#f59e0b;"><?= number_format((int)$s['co2_offset_tons']) ?> Tons</strong></div>
          </div>
          <a href="simulator.php?id=<?= (int)$s['id'] ?>" class="btn btn-primary btn-block btn-sm" style="margin-top:auto;">
            <?= t('Load in 3D Simulator', 'فتح في المحاكي 3D') ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
