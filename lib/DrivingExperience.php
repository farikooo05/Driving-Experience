<?php
class DrivingExperience {
    public int $id;
    public string $date;
    public string $startTime;
    public string $endTime;
    public float $mileage;
    public string $weather;
    public string $traffic;
    public string $visibility;
    public string $road;
    public ?string $maneuvers;

    public function __construct(array $row) {
        $this->id = (int)$row['id'];
        $this->date = $row['date'];
        $this->startTime = $row['start_time'];
        $this->endTime = $row['end_time'];
        $this->mileage = (float)$row['mileage'];
        $this->weather = $row['weather_name'];
        $this->traffic = $row['traffic_name'];
        $this->visibility = $row['visibility_name'];
        $this->road = $row['road_name'];
        $this->maneuvers = $row['maneuvers'] ?? null;
    }
}
