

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
