<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('HELIOS 3D | 3D Clean Energy & Smart City Simulator', 'HELIOS 3D | محاكي الفيزياء والطاقة المتجددة التفاعلي');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4500');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$scenariosCount = (int)$pdo->query("SELECT COUNT(*) FROM grid_scenarios")->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<!-- 6-Slide Auto-Rotating Clean Energy Hero Showcase (Zero Arrows, Minimal Line Dots) -->
<section class="helios-hero" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-viewport" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'ar' ? $slide['title_ar'] : $slide['title_en'];
      $sSub   = $LANG === 'ar' ? $slide['subtitle_ar'] : $slide['subtitle_en'];
      $sBtn   = $LANG === 'ar' ? $slide['btn_ar'] : $slide['btn_en'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-pan" />
        <div class="helios-scrim"></div>
        <div class="hero-content-layer">
          <div class="container-ultra">
            <div class="hero-content-box">
              <div class="telemetry-pill">
                <span class="emerald-pulse"></span>
                <span><?= htmlspecialchars($slide['metric_badge']) ?></span>
              </div>
              <h1><?= htmlspecialchars($sTitle) ?></h1>
              <p><?= htmlspecialchars($sSub) ?></p>
              <div class="hero-actions">
                <a href="<?= htmlspecialchars($slide['button_link'] ?: 'simulator.php') ?>" class="btn btn-primary btn-lg">
                  <?= htmlspecialchars($sBtn) ?>
                </a>
                <a href="login.php?demo=1" class="btn btn-glass btn-lg">
                  <?= t('Launch Demo Engineer Account', 'جرّب بحساب مهندس Demo') ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Clean Minimalist Line Dots Only (Zero Arrows) -->
    <div class="hero-line-dots" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="line-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Live Grid Telemetry KPIs -->
<section class="kpi-strip-band">
  <div class="container-ultra">
    <div class="kpi-grid-4">
      <div class="kpi-tile">
        <span><?= t('WIND POWER MODEL', 'نموذج طاقة الرياح') ?></span>
        <strong>P = ½ρAv³Cp</strong>
      </div>
      <div class="kpi-tile">
        <span><?= t('SOLAR IRRADIANCE', 'الإشعاع الشمسي') ?></span>
        <strong>1,000 W/m²</strong>
      </div>
      <div class="kpi-tile">
        <span><?= t('GRID FREQUENCY SYNC', 'تردد الشبكة الذكية') ?></span>
        <strong>50.00 Hz</strong>
      </div>
      <div class="kpi-tile">
        <span><?= t('SAVED CITY SCENARIOS', 'مخططات المدن المحفوظة') ?></span>
        <strong><?= $scenariosCount + 140 ?>+</strong>
      </div>
    </div>
  </div>
</section>

<!-- Engineering Pillars -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('DIGITAL TWIN ARCHITECTURE', 'هندسة التوأم الرقمي') ?></span>
        <h2><?= t('Interactive 3D Physics & Renewable Grid Modeling', 'محاكاة فيزيائية ثلاثية الأبعاد وتخطيط الشبكات النظيفة') ?></h2>
      </div>
      <a href="simulator.php" class="btn btn-primary"><?= t('Open 3D Simulator', 'افتح المحاكي ثلاثي الأبعاد') ?></a>
    </div>

    <div class="bento-grid-3">
      <article class="helios-card">
        <span class="card-num">01</span>
        <h3><?= t('3D Smart City Terrain & Asset Placement', 'تضاريس المدينة الذكية ونشر وحدات الطاقة') ?></h3>
        <p><?= t('Place spinning offshore/onshore wind turbines, sun-tracking solar arrays, and lithium battery banks across a real-time 3D city landscape.', 'أضف توربينات الرياح الدوارة ومصفوفات الألواح الشمسية وبطاريات التخزين في بيئة مدينة ذكية ثلاثية الأبعاد.') ?></p>
        <a href="simulator.php" class="card-link"><?= t('Launch 3D Viewport', 'انتقل إلى المحاكي') ?></a>
      </article>

      <article class="helios-card">
        <span class="card-num">02</span>
        <h3><?= t('Real-Time Sun Angle & Wind Speed Physics', 'التحكم اللحظي بزاوية الشمس وسرعة الرياح') ?></h3>
        <p><?= t('Adjust wind velocity (m/s) and solar elevation angle (0°–90°) to observe live turbine rotor RPM, directional shadows, and net megawatt surplus.', 'غيّر سرعة الرياح (م/ث) وزاوية ارتفاع الشمس لمشاهدة تغير سرعة دوران التوربينات والظلال وصافي الإنتاج بالميغاواط.') ?></p>
        <a href="physics-lab.php" class="card-link"><?= t('Explore Physics Lab', 'افتح مختبر الفيزياء') ?></a>
      </article>

      <article class="helios-card">
        <span class="card-num">03</span>
        <h3><?= t('Carbon Offset & Grid Stability Telemetry', 'تحليلات خفض الكربون واستقرار الشبكة') ?></h3>
        <p><?= t('Automatically calculate annual CO₂ emissions avoided, battery state-of-charge balance, and export scenarios directly to MySQL.', 'احسب تلقائياً كمية انبعاثات ثاني أكسيد الكربون التي تم تجنبها وتوازن الشحن واحفظ السيناريو في قاعدة البيانات.') ?></p>
        <a href="scenarios.php" class="card-link"><?= t('View Saved Scenarios', 'استعرض السيناريوهات') ?></a>
      </article>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
