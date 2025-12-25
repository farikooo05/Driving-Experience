<?php
require_once "../lib/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Required fields check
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
        INSERT INTO driving_experience
        (date, start_time, end_time, mileage, weather_id, traffic_id, visibility_id, road_id)
        VALUES
        (:date, :start_time, :end_time, :mileage, :weather, :traffic, :visibility, :road)
    ");

    $stmt->execute([
        ":date" => $_POST["date"],
        ":start_time" => $_POST["start_time"],
        ":end_time" => $_POST["end_time"],
        ":mileage" => $_POST["mileage"],
        ":weather" => $_POST["weather"],
        ":traffic" => $_POST["traffic"],
        ":visibility" => $_POST["visibility"],
        ":road" => $_POST["road"]
    ]);

    $experienceId = $conn->lastInsertId();

    if (!empty($_POST['maneuvers'])) {
    $stmtM = $conn->prepare("
        INSERT INTO driving_experience_maneuver
        (driving_experience_id, maneuver_id)
        VALUES (?, ?)
    ");

    foreach ($_POST['maneuvers'] as $mid) {
        $stmtM->execute([$experienceId, $mid]);
    }
}


    header("Location: ../Summary/Summary.php");
    exit;
}
