<?php
require_once 'DBconnect.php';
header('Content-Type: application/json; charset=utf-8');
$sport_id = filter_input(INPUT_GET, 'sport_id', FILTER_VALIDATE_INT);
$start = $_GET['start_date'] ?? '';
$end = $_GET['end_date'] ?? '';
function valid_date_value(string $value): bool {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}
if (!$sport_id || !valid_date_value($start) || !valid_date_value($end) || $end < $start) {
    http_response_code(400);
    echo json_encode(['clash' => false, 'message' => 'Enter a valid date range.']);
    exit;
}
$stmt = mysqli_prepare($conn, "SELECT 1 FROM tournaments
    WHERE sport_id = ?
      AND start_date <= ? AND end_date >= ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'iss', $sport_id, $end, $start);
mysqli_stmt_execute($stmt);
$clash = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
echo json_encode(['clash' => $clash]);
?>
