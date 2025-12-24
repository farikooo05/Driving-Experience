<?php
require_once "../lib/db.php";

if (isset($_GET['token'], $_SESSION['id_map'][$_GET['token']])) {
    $id = $_SESSION['id_map'][$_GET['token']];
    $stmt = $conn->prepare("DELETE FROM driving_experience WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: Summary.php");
exit;
