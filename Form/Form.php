<?php
require_once "../lib/db.php";

/* Fetch select options from database */
$weatherList = $conn->query("SELECT id, label FROM weather")->fetchAll(PDO::FETCH_ASSOC);
$trafficList = $conn->query("SELECT id, label FROM traffic")->fetchAll(PDO::FETCH_ASSOC);
$visibilityList = $conn->query("SELECT id, label FROM visibility")->fetchAll(PDO::FETCH_ASSOC);
$roadList = $conn->query("SELECT id, label FROM road")->fetchAll(PDO::FETCH_ASSOC);
$maneuverList = $conn->query("SELECT id, label FROM maneuver")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driving Experience Form</title>

    <link rel="stylesheet" href="Form.css">
</head>
<body>

<header>
    <h1>Driving Experience Form</h1>
</header>

<main>
    <div class="content-wrapper">
        <section class="form-container">

            <form action="save.php" method="POST">

                <!-- Date -->
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>

                <!-- Start Time -->
                <label for="start-time">Start Time:</label>
                <input type="time" id="start-time" name="start_time" required>

                <!-- End Time -->
                <label for="end-time">End Time:</label>
                <input type="time" id="end-time" name="end_time" required>

                <!-- Mileage -->
                <label for="mileage">Mileage (km):</label>
                <input
                    type="number"
                    id="mileage"
                    name="mileage"
                    min="1"
                    required
                >

                <!-- Weather -->
                <label for="weather-condition">Weather:</label>
                <select id="weather-condition" name="weather" required>
                    <option value="">-- Choose --</option>
                    <?php foreach ($weatherList as $w): ?>
                        <option value="<?= $w['id'] ?>">
                            <?= htmlspecialchars($w['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Traffic -->
                <label for="traffic-condition">Traffic Condition:</label>
                <select id="traffic-condition" name="traffic" required>
                    <option value="">-- Choose --</option>
                    <?php foreach ($trafficList as $t): ?>
                        <option value="<?= $t['id'] ?>">
                            <?= htmlspecialchars($t['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Visibility -->
                <label for="visibility">Visibility:</label>
                <select id="visibility" name="visibility" required>
                    <option value="">-- Choose --</option>
                    <?php foreach ($visibilityList as $v): ?>
                        <option value="<?= $v['id'] ?>">
                            <?= htmlspecialchars($v['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Road -->
                <label for="road-condition">Road Condition:</label>
                <select id="road-condition" name="road" required>
                    <option value="">-- Choose --</option>
                    <?php foreach ($roadList as $r): ?>
                        <option value="<?= $r['id'] ?>">
                            <?= htmlspecialchars($r['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Maneuvers (Optional)</label>
                <div class="checkbox-group">
                    <?php foreach ($maneuverList as $m): ?>
                        <label>
                            <input type="checkbox" name="maneuvers[]" value="<?= $m['id'] ?>">
                            <?= htmlspecialchars($m['label']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>


                <!-- Submit -->
                <button type="submit">Submit</button>

                <!-- Summary Link -->
                <a class="summary-button"
                   href="/HWP Backend/Summary/Summary.php">
                    View Summary
                </a>

            </form>

        </section>
    </div>
</main>

<footer>
    <p>&copy; 2024 Farid Valiyev. All rights reserved.</p>
    <p>Contact: <a href="mailto:farid.fv1@gmail.com">farid.fv1@gmail.com</a></p>
</footer>

</body>
</html>
