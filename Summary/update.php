<?php
require_once "../lib/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        die("Invalid ID");
    }

    // Required fields
    $required = ['date','start_time','end_time','mileage','weather','traffic','visibility','road'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            die("Missing field: $field");
        }
    }

    // Logical time validation
    if ($_POST['end_time'] <= $_POST['start_time']) {
        die("End time must be after start time");
    }

    // Mileage validation
    if (!is_numeric($_POST['mileage']) || $_POST['mileage'] <= 0) {
        die("Invalid mileage");
    }

    $stmt = $conn->prepare("
        UPDATE driving_experience SET
            date = :date,
            start_time = :start_time,
            end_time = :end_time,
            mileage = :mileage,
            weather_id = :weather,
            traffic_id = :traffic,
            visibility_id = :visibility,
            road_id = :road
        WHERE id = :id
    ");

    $stmt->execute([
        ":date" => $_POST['date'],
        ":start_time" => $_POST['start_time'],
        ":end_time" => $_POST['end_time'],
        ":mileage" => $_POST['mileage'],
        ":weather" => $_POST['weather'],
        ":traffic" => $_POST['traffic'],
        ":visibility" => $_POST['visibility'],
        ":road" => $_POST['road'],
        ":id" => $_POST['id']
    ]);

    header("Location: Summary.php");
    exit;
}
