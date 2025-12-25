<?php
require_once "../lib/db.php";
require_once "../lib/DrivingExperience.php";


$stmt = $conn->query("
    SELECT de.*, 
           w.label AS weather_name,
           t.label AS traffic_name,
           v.label AS visibility_name,
           r.label AS road_name,
           GROUP_CONCAT(m.label SEPARATOR ', ') AS maneuvers
    FROM driving_experience de
    JOIN weather w ON de.weather_id = w.id
    JOIN traffic t ON de.traffic_id = t.id
    JOIN visibility v ON de.visibility_id = v.id
    JOIN road r ON de.road_id = r.id
    LEFT JOIN driving_experience_maneuver dem ON dem.driving_experience_id = de.id
    LEFT JOIN maneuver m ON m.id = dem.maneuver_id
    GROUP BY de.id
    ORDER BY de.date DESC
");


$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$experiences = [];

foreach ($rows as $row) {
    $experiences[] = new DrivingExperience($row);
}


/* Compute total distance */
$totalDistance = array_sum(array_column($rows, "mileage"));

/* Reset token map */
$_SESSION['id_map'] = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driving Experience Summary</title>
    <link rel="stylesheet" href="Summary.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <header>
        <h1>Driving Experience Summary</h1>
    </header>

    <h2>Total Distance Covered:</h2>
    <section id="total-distance-section">
        <p id="total-distance"><?= htmlspecialchars($totalDistance) ?> km</p>
    </section>

    <section id="summary">
        <h2>All Driving Records</h2>

        <section id="filters-panel">
            <div class="filters-grid">

                <div>
                    <label>Weather</label>
                    <select id="weatherFilter">
                        <option value="">All</option>
                    </select>
                </div>

                <div>
                    <label>Road</label>
                    <select id="roadFilter">
                        <option value="">All</option>
                    </select>
                </div>

                <div>
                    <label>Traffic</label>
                    <select id="trafficFilter">
                        <option value="">All</option>
                    </select>
                </div>

                <div>
                    <label>From</label>
                    <input type="date" id="fromDate">
                </div>

                <div>
                    <label>To</label>
                    <input type="date" id="toDate">
                </div>

                <!-- REQUIRED BY JS -->
                <div>
                    <label>Sort by</label>
                    <select id="sortBy">
                        <option value="date">Date</option>
                        <option value="mileage">Mileage</option>
                    </select>
                </div>

                <div>
                    <label>Direction</label>
                    <select id="sortDir">
                        <option value="desc">DESC</option>
                        <option value="asc">ASC</option>
                    </select>
                </div>

                <div>
                    <label>Rows per page</label>
                    <select id="rowsPerPage">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="filters-actions">
            <button id="applyFilters" type="button">Apply</button>
            <button id="resetFilters" type="button">Reset</button>
        </div>

        <!-- REQUIRED BY JS -->
        <div class="total-box">
            <div>Total Distance (filtered)</div>
            <strong id="filtered-distance">0 km</strong>
        </div>
    </section>



        <div id="experience-table-wrapper">
            <table id="experience-table">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Mileage</th>
                    <th>Weather</th>
                    <th>Traffic</th>
                    <th>Visibility</th>
                    <th>Road</th>
                    <th>Maneuvers</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                    <?php if (!$experiences): ?>
                        <tr><td colspan="9">No data found</td></tr>
                    <?php else: ?>
                        <?php foreach ($experiences as $e): ?>
                            <?php
                            $token = bin2hex(random_bytes(16));
                            $_SESSION['id_map'][$token] = $e->id;
                            ?>
                            <tr>
                                <td data-label="Date"><?= htmlspecialchars($e->date) ?></td>
                                <td data-label="Start"><?= htmlspecialchars($e->startTime) ?></td>
                                <td data-label="End"><?= htmlspecialchars($e->endTime) ?></td>
                                <td data-label="Mileage"><?= htmlspecialchars($e->mileage) ?> km</td>
                                <td data-label="Weather"><?= htmlspecialchars($e->weather) ?></td>
                                <td data-label="Traffic"><?= htmlspecialchars($e->traffic) ?></td>
                                <td data-label="Visibility"><?= htmlspecialchars($e->visibility) ?></td>
                                <td data-label="Road"><?= htmlspecialchars($e->road) ?></td>
                                <td data-label="Maneuvers"><?= htmlspecialchars($e->maneuvers ?? '—') ?></td>
                                <td>
                                    <a href="edit.php?token=<?= $token ?>" class="edit-btn">Edit</a> |
                                    <a href="delete.php?token=<?= $token ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Delete this entry?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>

            </table>
        </div>

        <h2>Driving Evolution</h2>

        <div id="evolution-charts">
            <div class="chart-container chart-line">
                <canvas id="distanceChart"></canvas>
            </div>

            <div class="chart-container chart-line">
                <canvas id="timeChart"></canvas>
            </div>
        </div>



        <h2>Driving Conditions Distribution</h2>

        <div id="charts-wrapper">
            <div class="chart-container chart-pie">
                <canvas id="weatherChart"></canvas>
            </div>
            <div class="chart-container chart-pie">
                <canvas id="trafficChart"></canvas>
            </div>
            <div class="chart-container chart-pie">
                <canvas id="visibilityChart"></canvas>
            </div>
            <div class="chart-container chart-pie">
                <canvas id="roadChart"></canvas>
            </div>
        </div>

    </section>

    <div class="back-button-wrapper end">
        <a href="/HWP Backend/Form/Form.php" class="back-button">
            ← Back to Form
        </a>
    </div>



<script src="chart.js"></script>
<script src="filter.js"></script>

</body>
</html>
