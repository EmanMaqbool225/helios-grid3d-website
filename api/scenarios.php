<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'save') {
    $cityName  = trim($input['city_name'] ?? 'Smart City Grid 3D');
    $turbines  = (int)($input['wind_turbines'] ?? 0);
    $solars    = (int)($input['solar_arrays'] ?? 0);
    $batteries = (int)($input['battery_banks'] ?? 0);
    $windSpeed = (float)($input['wind_speed_ms'] ?? 14.5);
    $sunAngle  = (int)($input['sun_elevation_deg'] ?? 65);
    $demand    = (float)($input['city_demand_mw'] ?? 42.0);
    $genMw     = (float)($input['generated_mw'] ?? 50.0);
    $co2       = (int)($input['co2_offset_tons'] ?? 15000);
    $sceneJson = json_encode($input['scene'] ?? [], JSON_UNESCAPED_UNICODE);

    $code = 'GRD-' . random_int(910, 999);
    $ins = $pdo->prepare("
        INSERT INTO grid_scenarios (user_id, scenario_code, city_name, wind_turbines, solar_arrays, battery_banks, wind_speed_ms, sun_elevation_deg, city_demand_mw, generated_mw, co2_offset_tons, scene_json)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $ins->execute([$userId, $code, $cityName, $turbines, $solars, $batteries, $windSpeed, $sunAngle, $demand, $genMw, $co2, $sceneJson]);

    echo json_encode(['success' => true, 'scenario_code' => $code]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
