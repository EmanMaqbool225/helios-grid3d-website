<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->execute(['engineer@helios3d.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        header('Location: simulator.php');
        exit;
    }
}

$pageTitle = t('Engineer Sign In | HELIOS 3D', 'دخول المهندسين | HELIOS 3D');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded" style="display:grid; place-items:center;">
  <div class="helios-card" style="width:100%; max-width:450px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <span class="kicker">ENGINEERING PORTAL</span>
      <h2><?= t('Sign in to HELIOS 3D', 'بوابة مهندسي الطاقة') ?></h2>
      <p><?= t('Launch immediately with our Principal Grid Architect Demo Account', 'ادخل بضغطة زر عبر حساب مهندس طاقة تجريبي جاهز') ?></p>
      <a href="login.php?demo=1" class="btn btn-emerald-soft btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('One-Click Demo Engineer Login', 'دخول فوري بحساب مهندس Demo') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('or continue with email', 'أو عبر البريد الإلكتروني') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('Work Email', 'البريد الإلكتروني') ?></label>
        <input type="email" name="email" dir="ltr" value="engineer@helios3d.io" required />
      </div>
      <div class="form-group">
        <label><?= t('Password', 'كلمة المرور') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><?= t('Sign In', 'تسجيل الدخول') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
