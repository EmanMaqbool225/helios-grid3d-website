  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong style="font-family:var(--font-display); font-size:1.45rem; color:#38bdf8;">HELIOS 3D</strong>
        <p><?= t('Enterprise-grade 3D clean energy simulation, aerodynamic wind power modeling, and smart city microgrid planning platform.', 'منصة هندسية متكاملة لمحاكاة الطاقة المتجددة وتخطيط الشبكات الذكية للمدن بتقنية ثلاثية الأبعاد.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('Simulation Suite', 'منظومة المحاكاة') ?></h4>
          <a href="simulator.php"><?= t('Interactive 3D Smart City Grid', 'محاكي المدينة الذكية 3D') ?></a>
          <a href="physics-lab.php"><?= t('Wind & Solar Physics Equations', 'معادلات الفيزياء والطاقة') ?></a>
          <a href="scenarios.php"><?= t('Saved Grid Topologies', 'مخططات الشبكات المحفوظة') ?></a>
        </div>
        <div>
          <h4><?= t('Engineering Access', 'بوابة المهندسين') ?></h4>
          <a href="login.php?demo=1"><?= t('Launch Principal Engineer Demo', 'دخول فوري بحساب مهندس Demo') ?></a>
          <a href="login.php"><?= t('Account Sign In', 'تسجيل الدخول') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 Helios 3D Energy Systems. <?= t('All rights reserved.', 'جميع الحقوق محفوظة.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
