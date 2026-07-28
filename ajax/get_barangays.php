<?php
require_once '../config.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode([]); exit(); }

$area_id = isset($_GET['area_id']) ? intval($_GET['area_id']) : 0;

$barangays = [];
if ($area_id > 0) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT barangay_id, barangay_name FROM barangays WHERE area_id = ? ORDER BY barangay_name");
    $stmt->bind_param("i", $area_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $barangays[] = $row;
    $stmt->close();
    $conn->close();
}

echo json_encode($barangays);
?>
