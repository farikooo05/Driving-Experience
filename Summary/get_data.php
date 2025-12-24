<?php
require_once "../lib/db.php";

$stmt = $conn->query("
    SELECT 
        w.label AS weather,
        t.label AS traffic,
        v.label AS visibility,
        r.label AS road
    FROM driving_experience de
    JOIN weather w ON de.weather_id = w.id
    JOIN traffic t ON de.traffic_id = t.id
    JOIN visibility v ON de.visibility_id = v.id
    JOIN road r ON de.road_id = r.id
");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");
echo json_encode($data);
exit;
