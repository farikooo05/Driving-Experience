<?php
require_once "../lib/db.php";

if (!isset($_GET['token'], $_SESSION['id_map'][$_GET['token']])) {
    die("Invalid token");
}

$id = $_SESSION['id_map'][$_GET['token']];

/* Fetch experience */
$stmt = $conn->prepare("SELECT * FROM driving_experience WHERE id = ?");
$stmt->execute([$id]);
$exp = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$exp) {
    die("Record not found");
}

$maneuverList = $conn->query("SELECT id, label FROM maneuver")->fetchAll(PDO::FETCH_ASSOC);

$selectedManeuvers = $conn->prepare("
    SELECT maneuver_id
    FROM driving_experience_maneuver
    WHERE driving_experience_id = ?
");
$selectedManeuvers->execute([$id]);

$selectedIds = array_column(
    $selectedManeuvers->fetchAll(PDO::FETCH_ASSOC),
    'maneuver_id'
);

/* Fetch select lists */
$weatherList = $conn->query("SELECT id, label FROM weather")->fetchAll(PDO::FETCH_ASSOC);
$trafficList = $conn->query("SELECT id, label FROM traffic")->fetchAll(PDO::FETCH_ASSOC);
$visibilityList = $conn->query("SELECT id, label FROM visibility")->fetchAll(PDO::FETCH_ASSOC);
$roadList = $conn->query("SELECT id, label FROM road")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="edit.css">
    <title>Edit Driving Experience</title>
</head>
<body>

<h1>Edit Driving Experience</h1>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $exp['id'] ?>">

    <label>Date</label>
    <input type="date" name="date" value="<?= htmlspecialchars($exp['date']) ?>" required>

    <label>Start</label>
    <input type="time" name="start_time" value="<?= htmlspecialchars($exp['start_time']) ?>" required>

    <label>End</label>
    <input type="time" name="end_time" value="<?= htmlspecialchars($exp['end_time']) ?>" required>

    <label>Mileage</label>
    <input type="number" name="mileage" value="<?= htmlspecialchars($exp['mileage']) ?>" required>

    <label>Weather</label>
    <select name="weather">
        <?php foreach ($weatherList as $w): ?>
            <option value="<?= $w['id'] ?>" <?= $w['id'] == $exp['weather_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($w['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Traffic</label>
    <select name="traffic">
        <?php foreach ($trafficList as $t): ?>
            <option value="<?= $t['id'] ?>" <?= $t['id'] == $exp['traffic_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Visibility</label>
    <select name="visibility">
        <?php foreach ($visibilityList as $v): ?>
            <option value="<?= $v['id'] ?>" <?= $v['id'] == $exp['visibility_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($v['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Road</label>
    <select name="road">
        <?php foreach ($roadList as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $r['id'] == $exp['road_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Maneuvers</label>
    <div class="checkbox-group">
        <?php foreach ($maneuverList as $m): ?>
            <label>
                <input type="checkbox"
                    name="maneuvers[]"
                    value="<?= $m['id'] ?>"
                    <?= in_array($m['id'], $selectedIds) ? 'checked' : '' ?>>
                <?= htmlspecialchars($m['label']) ?>
            </label>
        <?php endforeach; ?>
    </div>


    <button type="submit">Update</button>
</form>

</body>
</html>
