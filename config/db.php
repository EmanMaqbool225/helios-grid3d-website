<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default language is English ('en'), with Arabic ('ar') toggle option
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'en';
$DIR  = $LANG === 'ar' ? 'rtl' : 'ltr';

function t(string $en, string $ar): string {
    global $LANG;
    return $LANG === 'ar' ? $ar : $en;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '736313293';
$DB_NAME = 'eman-pro_helios-grid3d_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role_title VARCHAR(120) DEFAULT 'Principal Energy Architect',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_en VARCHAR(255) NOT NULL,
            title_ar VARCHAR(255) NOT NULL,
            subtitle_en TEXT,
            subtitle_ar TEXT,
            metric_badge VARCHAR(100) DEFAULT '99.4% GRID EFFICIENCY',
            btn_en VARCHAR(100) DEFAULT 'Launch 3D Grid Simulator',
            btn_ar VARCHAR(100) DEFAULT 'افتح محاكي الشبكة 3D',
            button_link VARCHAR(255) DEFAULT 'simulator.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS grid_scenarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            scenario_code VARCHAR(30) NOT NULL UNIQUE,
            city_name VARCHAR(200) NOT NULL,
            wind_turbines INT DEFAULT 4,
            solar_arrays INT DEFAULT 6,
            battery_banks INT DEFAULT 2,
            wind_speed_ms DECIMAL(4,1) DEFAULT 14.5,
            sun_elevation_deg INT DEFAULT 65,
            city_demand_mw DECIMAL(8,2) DEFAULT 42.00,
            generated_mw DECIMAL(8,2) DEFAULT 54.80,
            co2_offset_tons INT DEFAULT 18400,
            scene_json LONGTEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Chief Grid Director']);
    }

    // Demo Principal Energy Architect (engineer@helios3d.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['engineer@helios3d.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role_title) VALUES (?, ?, ?, 'Principal Grid Architect')")
            ->execute(['Dr. Henrik Lindqvist — د. هنريك ليندكفيست', 'engineer@helios3d.io', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 6 Auto-Rotating High-Resolution Clean Energy & Smart City Hero Slides
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_en, title_ar, subtitle_en, subtitle_ar, metric_badge, btn_en, btn_ar, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                '3D Clean Energy Digital Twin & Smart City Grid Physics',
                'التوأم الرقمي ثلاثي الأبعاد للطاقة النظيفة وشبكات المدن الذكية',
                'Deploy offshore wind turbines, photovoltaic solar farms, and grid-scale storage across 3D terrain while simulating real-time aerodynamic and solar physics.',
                'انشر توربينات الرياح والألواح الشمسية وبطاريات التخزين في تضاريس 3D مع محاكاة فيزيائية لحظية لإنتاج الطاقة.',
                'REAL-TIME PHYSICS ENGINE',
                'Launch 3D Grid Simulator', 'افتح محاكي الطاقة 3D',
                'simulator.php',
                'https://images.unsplash.com/photo-1466611653911-95081537e5b7?auto=format&fit=crop&w=1800&q=85',
                1
            ],
            [
                'Dynamic Solar Irradiance & Photovoltaic Angle Telemetry',
                'محاكاة زاوية الشمس والإشعاع الكهروضوئي بدقة هندسية',
                'Adjust solar elevation from dawn to zenith and watch panel efficiency, megawatt output, and city grid load respond instantaneously.',
                'تحكم في زاوية ارتفاع الشمس من الفجر حتى الذروة وراقب كفاءة الألواح وإنتاج الميغاواط واستقرار الشبكة لحظياً.',
                'SOLAR IRRADIANCE MODEL',
                'Open Physics Lab', 'افتح مختبر الفيزياء',
                'physics-lab.php',
                'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1800&q=85',
                2
            ],
            [
                'Aerodynamic Wind Turbine Blade Velocity & Power Curves',
                'ديناميكا الهواء وسرعة دوران توربينات الرياح',
                'Simulate cubic wind power generation (P = ½ρAv³Cp) in 3D with synchronized rotor RPM and live grid frequency balancing.',
                'حاكِ معادلة طاقة الرياح التكعيبية في فضاء ثلاثي الأبعاد مع تزامن سرعة دوران الشفرات وتوازن تردد الشبكة.',
                'AERODYNAMIC TELEMETRY',
                'Explore Saved Grids', 'استعرض الشبكات المحفوظة',
                'scenarios.php',
                'https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?auto=format&fit=crop&w=1800&q=85',
                3
            ],
            [
                'Zero-Carbon Urban Microgrids & Battery Storage Dispatch',
                'الشبكات الحضرية الخالية من الكربون وتخزين الطاقة',
                'Balance urban residential and industrial demand with high-capacity lithium-iron storage banks and automated carbon offset reporting.',
                'وازن استهلاك الأحياء السكنية والصناعية عبر وحدات التخزين عالية السعة وتقارير خفض الانبعاثات الكربونية.',
                'NET-ZERO INFRASTRUCTURE',
                'Try Demo Engineer Account', 'جرّب بحساب مهندس Demo',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1800&q=85',
                4
            ],
            [
                'Executive Multi-Scenario Grid Planning & Cloud Persistence',
                'تخطيط سيناريوهات الطاقة المتعددة والحفظ السحابي',
                'Save complete 3D smart-city energy topologies to MySQL, compare capital efficiency, and export engineering readiness metrics.',
                'احفظ مخططات المدن الذكية ثلاثية الأبعاد في قاعدة البيانات وقارن كفاءة الإنتاج والاستدامة لكل مشروع.',
                'ENTERPRISE DIGITAL TWIN',
                'Launch 3D Grid Simulator', 'افتح محاكي الشبكة 3D',
                'simulator.php',
                'https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?auto=format&fit=crop&w=1800&q=85',
                5
            ],
            [
                'Next-Generation Sustainable Architecture & Smart Infrastructure',
                'الجيل القادم من البنية التحتية المستدامة والمدن الذكية',
                'Built for energy engineers, urban planners, and sustainability directors seeking clarity and interactive 3D precision.',
                'مصممة لمهندسي الطاقة ومخططي المدن ومديري الاستدامة الباحثين عن الدقة الهندسية والمعاينة ثلاثية الأبعاد.',
                'ISO 50001 ALIGNED',
                'Launch 3D Grid Simulator', 'افتح محاكي الطاقة 3D',
                'simulator.php',
                'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1800&q=85',
                6
            ]
        ];
        foreach ($slidesSeed as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed Pre-Built 3D Smart City Grid Scenarios
    if ((int)$pdo->query("SELECT COUNT(*) FROM grid_scenarios")->fetchColumn() === 0) {
        $scene1 = json_encode([
            ['type' => 'turbine', 'x' => -2.2, 'z' => -1.8],
            ['type' => 'turbine', 'x' => -0.8, 'z' => -2.1],
            ['type' => 'turbine', 'x' => 0.7,  'z' => -1.9],
            ['type' => 'turbine', 'x' => 2.1,  'z' => -1.7],
            ['type' => 'solar',   'x' => -1.8, 'z' => 0.4],
            ['type' => 'solar',   'x' => -0.6, 'z' => 0.4],
            ['type' => 'solar',   'x' => 0.6,  'z' => 0.4],
            ['type' => 'solar',   'x' => 1.8,  'z' => 0.4],
            ['type' => 'battery', 'x' => -1.2, 'z' => 1.8],
            ['type' => 'battery', 'x' => 1.2,  'z' => 1.8]
        ], JSON_UNESCAPED_UNICODE);

        $scene2 = json_encode([
            ['type' => 'solar',   'x' => -2.0, 'z' => -1.2],
            ['type' => 'solar',   'x' => -0.7, 'z' => -1.2],
            ['type' => 'solar',   'x' => 0.7,  'z' => -1.2],
            ['type' => 'solar',   'x' => 2.0,  'z' => -1.2],
            ['type' => 'solar',   'x' => -1.3, 'z' => 0.3],
            ['type' => 'solar',   'x' => 1.3,  'z' => 0.3],
            ['type' => 'turbine', 'x' => 0,    'z' => -2.2],
            ['type' => 'battery', 'x' => 0,    'z' => 1.7]
        ], JSON_UNESCAPED_UNICODE);

        $insG = $pdo->prepare("INSERT INTO grid_scenarios (user_id, scenario_code, city_name, wind_turbines, solar_arrays, battery_banks, wind_speed_ms, sun_elevation_deg, city_demand_mw, generated_mw, co2_offset_tons, scene_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insG->execute([$demoUserId, 'GRD-901', 'Nordic Coastal Smart District — Sector A', 4, 4, 2, 15.5, 68, 42.0, 56.4, 21400, $scene1]);
        $insG->execute([$demoUserId, 'GRD-902', 'Arabian Desert Solar & Hydrogen Hub', 1, 6, 1, 9.2, 82, 38.0, 44.8, 17900, $scene2]);
    }

    $defaults = [
        'site_name' => 'HELIOS 3D — Clean Energy & Smart City Digital Twin',
        'slider_interval_ms' => '4500'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
