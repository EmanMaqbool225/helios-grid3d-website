<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('3D Clean Energy & Smart City Simulator | HELIOS 3D', 'محاكي الطاقة النظيفة والمدينة الذكية 3D | HELIOS 3D');

$scenarioId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($scenarioId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM grid_scenarios WHERE id = ?");
    $stmt->execute([$scenarioId]);
    $sc = $stmt->fetch();
} else {
    $sc = $pdo->query("SELECT * FROM grid_scenarios ORDER BY id ASC LIMIT 1")->fetch();
}

$cityName   = $sc['city_name'] ?? 'Nordic Coastal Smart District — Sector A';
$windSpeed  = $sc['wind_speed_ms'] ?? 14.5;
$sunAngle   = $sc['sun_elevation_deg'] ?? 65;
$cityDemand = $sc['city_demand_mw'] ?? 42.0;
$sceneJson  = $sc['scene_json'] ?? '[]';

require_once __DIR__ . '/includes/header.php';
?>

<main class="sim-workspace">
  <div class="container-ultra">
    <!-- Top Telemetry & Save Bar -->
    <div class="sim-top-bar">
      <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap; flex:1;">
        <input type="text" id="simCityName" value="<?= htmlspecialchars($cityName) ?>" style="max-width:340px; font-weight:700;" />
        <span class="grid-status-badge" id="gridBalanceStatus">GRID SURPLUS: +12.8 MW</span>
      </div>
      <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <button type="button" id="resetSimCamBtn" class="btn btn-outline btn-sm"><?= t('Reset 3D View', 'إعادة ضبط الكاميرا') ?></button>
        <button type="button" id="saveScenarioBtn" class="btn btn-primary btn-sm"><?= t('Save Grid Scenario', 'حفظ السيناريو في القاعدة') ?></button>
      </div>
    </div>

    <!-- Live Physics Telemetry Strip -->
    <div class="telemetry-bar-4">
      <div class="tel-box">
        <small><?= t('TOTAL CLEAN GENERATION', 'إجمالي التوليد النظيف') ?></small>
        <strong id="telTotalGen" style="color:#10b981;">0.0 MW</strong>
      </div>
      <div class="tel-box">
        <small><?= t('URBAN GRID DEMAND', 'استهلاك المدينة الذكية') ?></small>
        <strong id="telCityDemand" style="color:#38bdf8;"><?= number_format((float)$cityDemand, 1) ?> MW</strong>
      </div>
      <div class="tel-box">
        <small><?= t('ANNUAL CO₂ OFFSET', 'خفض الانبعاثات السنوي') ?></small>
        <strong id="telCo2Offset" style="color:#f59e0b;">0 Tons</strong>
      </div>
      <div class="tel-box">
        <small><?= t('ACTIVE INFRASTRUCTURE', 'الوحدات النشطة') ?></small>
        <strong id="telUnitsCount">0 Units</strong>
      </div>
    </div>

    <!-- Split 3D Canvas & Physics Controls -->
    <div class="sim-split-grid">
      <aside class="sim-controls-sidebar">
        <!-- 1. Deploy Clean Energy Units -->
        <div class="sim-panel">
          <h4>1. <?= t('Deploy 3D Grid Infrastructure', 'إضافة وحدات توليد وتخزين 3D') ?></h4>
          <div class="deploy-btns-grid">
            <button type="button" class="deploy-unit-btn" data-unit="turbine">
              <strong>+ <?= t('Wind Turbine', 'توربين رياح') ?></strong>
              <small>4.5 MW Rated • 120m Rotor</small>
            </button>
            <button type="button" class="deploy-unit-btn" data-unit="solar">
              <strong>+ <?= t('Solar PV Array', 'مصفوفة شمسية') ?></strong>
              <small>3.2 MW Rated • Dual-Axis</small>
            </button>
            <button type="button" class="deploy-unit-btn" data-unit="battery">
              <strong>+ <?= t('Storage Bank', 'بطارية تخزين') ?></strong>
              <small>10 MWh LiFePO4 Grid Pack</small>
            </button>
            <button type="button" class="btn btn-outline btn-sm" id="clearLastUnitBtn">
              <?= t('Undo Last Unit', 'تراجع عن آخر وحدة') ?>
            </button>
          </div>
        </div>

        <!-- 2. Environmental Physics Sliders -->
        <div class="sim-panel">
          <h4>2. <?= t('Atmospheric & Solar Physics', 'متغيرات الفيزياء والطقس') ?></h4>

          <div class="form-group">
            <div style="display:flex; justify-content:space-between;">
              <label><?= t('Wind Velocity (m/s)', 'سرعة الرياح (م/ث)') ?></label>
              <strong id="lblWindVal" style="color:#38bdf8;"><?= $windSpeed ?> m/s</strong>
            </div>
            <input type="range" id="rngWindSpeed" min="0" max="25" step="0.5" value="<?= $windSpeed ?>" />
          </div>

          <div class="form-group">
            <div style="display:flex; justify-content:space-between;">
              <label><?= t('Solar Elevation Angle', 'زاوية ارتفاع الشمس') ?></label>
              <strong id="lblSunVal" style="color:#f59e0b;"><?= $sunAngle ?>°</strong>
            </div>
            <input type="range" id="rngSunAngle" min="5" max="90" step="1" value="<?= $sunAngle ?>" />
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <div style="display:flex; justify-content:space-between;">
              <label><?= t('City Load Demand (MW)', 'حمل استهلاك المدينة (MW)') ?></label>
              <strong id="lblDemandVal" style="color:#f87171;"><?= $cityDemand ?> MW</strong>
            </div>
            <input type="range" id="rngCityDemand" min="15" max="95" step="1" value="<?= $cityDemand ?>" />
          </div>
        </div>
      </aside>

      <!-- Real-Time Three.js 3D Smart City & Clean Energy Viewport -->
      <div class="sim-webgl-stage">
        <div id="energy3dCanvas" data-initial-scene="<?= htmlspecialchars($sceneJson) ?>"></div>
        <div class="sim-hud-caption">
          <?= t('Drag to Orbit 360° • Scroll to Zoom • Turbine RPM & Solar Shadows respond live to physics sliders', 'اسحب للتدوير 360° • عجلة الماوس للتقريب • تستجيب سرعة التوربينات وزاوية الظل لحظياً للمؤشرات') ?>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="assets/js/energy3d.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
