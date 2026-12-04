<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'en' ? 'ar' : 'en';
$toggleLabel = $LANG === 'en' ? 'العربية' : 'English';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'HELIOS 3D — Clean Energy & Smart City Digital Twin') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <span class="brand-emblem">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
          </svg>
        </span>
        <span class="brand-name">
          <strong>HELIOS 3D</strong>
          <small><?= t('Clean Energy & Smart Grid Twin', 'التوأم الرقمي للطاقة النظيفة') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('Overview', 'الرئيسية') ?></a>
        <a href="simulator.php" class="<?= $currentPage === 'simulator.php' ? 'active' : '' ?>"><?= t('3D Grid Simulator', 'محاكي الشبكة 3D') ?></a>
        <a href="physics-lab.php" class="<?= $currentPage === 'physics-lab.php' ? 'active' : '' ?>"><?= t('Physics & Telemetry', 'مختبر الفيزياء') ?></a>
        <a href="scenarios.php" class="<?= $currentPage === 'scenarios.php' ? 'active' : '' ?>"><?= t('Saved Grids', 'السيناريوهات المحفوظة') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-switch">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="scenarios.php" class="engineer-pill">
            <span class="emerald-pulse"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 20)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-sm"><?= t('Sign Out', 'خروج') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-emerald-soft btn-sm"><?= t('Demo Engineer', 'دخول تجريبي Demo') ?></a>
          <a href="login.php" class="btn btn-primary btn-sm"><?= t('Sign In', 'تسجيل الدخول') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
