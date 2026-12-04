# Helios 3D — 3D Clean Energy and Smart City Digital Twin

An enterprise-grade 3D renewable energy physics simulator and smart city microgrid planner built with Three.js WebGL, PHP 8, and MySQL, featuring English as the default layout with instant Arabic RTL support.

## Live Demo

https://eman-pro.alwaysdata.net/helios-grid3d/

## Key Features and Pages

- English default (LTR) with instant Arabic toggle (RTL) in the top navigation bar.
- Auto-rotating 6-slide clean energy showcase with clean progress indicators and no navigation arrows.
- `simulator.php`: Interactive 3D smart city grid simulator to deploy wind turbines, dual-axis solar PV arrays, and battery banks while controlling wind velocity, solar elevation angle, and city load in real time.
- `physics-lab.php`: Physics and telemetry lab covering Betz cubic wind power, solar cosine irradiance, and CO2 decarbonization formulas.
- `scenarios.php`: Saved smart city grid scenarios stored in MySQL.
- `login.php` and `admin/login.php`: One-click demo engineer account access and a private administration panel.

## Local Setup (XAMPP)

1. Move the `helios-grid3d` folder into `C:\xampp\htdocs\helios-grid3d`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/helios-grid3d/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Engineer Account:** Click `Demo Engineer` in the top bar or sign in with `engineer@helios3d.io` / `demo1234`.
- **Admin Panel:** Open `http://localhost/helios-grid3d/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/helios-grid3d/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
```[cite: 10]

---

### 7. المشروع السابع: LifeOS (`LifeOS`)

* **Repository name:** `LifeOS`
* **Description:** `Full-stack personal life operating system built with PHP 8+, MySQL, and vanilla JavaScript with Arabic and English support.`

```markdown
# LifeOS — Personal Life Operating System

A full-stack personal life operating system built with PHP 8+ using PDO prepared statements, MySQL, HTML5, CSS3, and vanilla JavaScript with HTML5 Canvas visualizations, supporting Arabic (RTL) and English (LTR) in a dark obsidian and emerald interface.

## Live Demo

https://eman-pro.alwaysdata.net/LifeOS/

## Key Features and Pages

- `index.php`: Landing overview and system preview.
- `login.php` and `register.php`: Account sign-in, registration, and one-click demo access.
- `dashboard.php`: Personal command dashboard with a focus gauge, Pomodoro timer, 7-day habit grid, daily priorities, vision board progress cards, and flow rhythm chart.
- `tasks.php`: Daily and weekly task planning with priority levels, categories, and project linking.
- `calendar.php`: Monthly visual schedule for planned tasks.
- `projects.php`: Milestone projects with progress tracking.
- `goals.php`: Vision board life goals with progress tracking.
- `habits.php`: Interactive 7-day habit tracker and streak counter.
- `analytics.php`: Productivity completion metrics, flow chart, and achievement badges.
- `notes.php`: Categorized personal notes and reflections.
- `profile.php` and `settings.php`: Profile management, Arabic/English switching, theme selection, and Pomodoro timer settings.

## Local Setup (XAMPP)

1. Copy the `LifeOS` folder into `C:\xampp\htdocs\LifeOS`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/LifeOS/` in your browser.
4. Import `sql/lifeos_schema.sql` in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Workspace:** Click `Demo Workspace` or sign in with `sarah@lifeos.app` / `LifeOS@2026`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/LifeOS/
- Upload the project files to the web directory, ensure `config/config.php` is configured with your AlwaysData MySQL credentials, and import `sql/lifeos_schema.sql` into your pre-existing database.
```[cite: 11]

---

هل ننتقل الآن إلى المشروع الثامن (**Lumière Paris v2**) والتاسع (**Mawid**)؟