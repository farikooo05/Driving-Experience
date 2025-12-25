<?php
require_once "../lib/db.php";

/*
 Distance per date
 Time per date (computed in SQL)
*/

$stmt = $conn->query("
    SELECT 
        date,
        mileage,
        TIMESTAMPDIFF(MINUTE, start_time, end_time) / 60 AS hours
    FROM driving_experience
    ORDER BY date ASC
");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");
echo json_encode($data);
exit;
