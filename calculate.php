<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}
$voltage = isset($_POST['voltage']) ? filter_var($_POST['voltage'], FILTER_VALIDATE_FLOAT) : false;
$current = isset($_POST['current']) ? filter_var($_POST['current'], FILTER_VALIDATE_FLOAT) : false;
$rate    = isset($_POST['rate']) ? filter_var($_POST['rate'], FILTER_VALIDATE_FLOAT) : false;

if ($voltage === false || $current === false || $rate === false || $voltage < 0 || $current < 0 || $rate < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid or missing parameters. Values must be non-negative numbers.']);
    exit;
}

// Calculate Power (kW)
// Power (Wh) = Voltage (V) * Current (A)
// Power (kW) = Power (Wh) / 1000
$power_kw = ($voltage * $current) / 1000;

// Rate in RM
$rate_rm = $rate / 100;

$hourly_data = [];

for ($hour = 1; $hour <= 24; $hour++) {
    // Energy (kWh) = Power (kW) * Hour
    $energy_kwh = $power_kw * $hour;
    
    // Total (RM) = Energy (kWh) * Rate (RM)
    $total_rm = $energy_kwh * $rate_rm;
    
    // Format to match example
    $hourly_data[] = [
        'id'     => $hour,
        'hour'   => $hour,
        'energy' => number_format($energy_kwh, 5, '.', ''), // 5 decimal places
        'total'  => number_format($total_rm, 2, '.', '')   // 2 decimal places
    ];
}

echo json_encode([
    'success' => true,
    'data' => [
        'power'       => number_format($power_kw, 5, '.', ''),
        'rate_rm'     => number_format($rate_rm, 3, '.', ''),
        'hourly_data' => $hourly_data
    ]
]);
