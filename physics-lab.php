<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('Renewable Physics & Engineering Formulas | HELIOS 3D', 'مختبر الفيزياء ومعادلات الطاقة | HELIOS 3D');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('MATHEMATICAL TELEMETRY', 'النمذجة الرياضية') ?></span>
        <h1><?= t('Clean Energy Physics Models Used in HELIOS 3D', 'المعادلات الفيزيائية المعتمدة في المحاكي ثلاثي الأبعاد') ?></h1>
      </div>
      <a href="simulator.php" class="btn btn-primary"><?= t('Test in 3D Simulator', 'اختبر في المحاكي 3D') ?></a>
    </div>

    <div class="bento-grid-3">
      <div class="helios-card">
        <span class="card-num">01 • WIND KINETICS</span>
        <h3><?= t('Betz Limit & Cubic Wind Power', 'قانون بيتز وطاقة الرياح التكعيبية') ?></h3>
        <div class="formula-box" dir="ltr">P_wind = 0.5 × ρ × A × v³ × Cp</div>
        <p><?= t('Power scales with the cube of wind velocity (v³), where ρ is air density (1.225 kg/m³), A is rotor swept area, and Cp is the aerodynamic power coefficient.', 'تتناسب الطاقة الناتجة طردياً مع مكعب سرعة الرياح، مما يفسر تسارع شفرات التوربينات وارتفاع الإنتاج عند زيادة سرعة الرياح.') ?></p>
      </div>

      <div class="helios-card">
        <span class="card-num">02 • PHOTOVOLTAICS</span>
        <h3><?= t('Solar Incidence & Cosine Projection', 'زاوية السقوط الشمسية والإشعاع') ?></h3>
        <div class="formula-box" dir="ltr">P_solar = G × A_pv × η × sin(θ_sun)</div>
        <p><?= t('Photovoltaic output depends on solar elevation angle θ_sun, array surface area, and monocrystalline cell efficiency η.', 'يعتمد إنتاج الألواح الشمسية على جيب زاوية ارتفاع الشمس وكفاءة الخلايا أحادية التبلور.') ?></p>
      </div>

      <div class="helios-card">
        <span class="card-num">03 • DECARBONIZATION</span>
        <h3><?= t('Grid Carbon Offset Calculation', 'حساب خفض الانبعاثات الكربونية') ?></h3>
        <div class="formula-box" dir="ltr">CO₂_saved = E_clean (MWh) × 0.485 tons</div>
        <p><?= t('Every megawatt-hour generated from clean wind and solar displaces fossil-fuel peaker plants, quantified in metric tons of CO₂ avoided annually.', 'كل ميغاواط-ساعة يتم توليده من مصادر نظيفة يقلل الانبعاثات الكربونية بمعدل 0.485 طن متري.') ?></p>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
