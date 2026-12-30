<?php
require_once 'DBconnect.php';
header('Content-Type: application/json; charset=utf-8');
$kind = $_GET['kind'] ?? '';
$value = trim($_GET['value'] ?? '');
$queries = [
    'user-login' => ['SELECT 1 FROM users WHERE login_id = ? LIMIT 1', 'This login ID is already in use.'],
    'user-email' => ['SELECT 1 FROM email_registry WHERE email = ? LIMIT 1', 'This email is already in use.'],
    'referee-email' => ['SELECT 1 FROM email_registry WHERE email = ? LIMIT 1', 'This referee email is already in use.'],
    'tournament-name' => ['SELECT 1 FROM tournaments WHERE LOWER(TRIM(name)) = LOWER(?) LIMIT 1', 'A tournament with this name already exists.'],
    'sport-name' => ['SELECT 1 FROM sports WHERE LOWER(sport_name) = LOWER(?) LIMIT 1', 'This sport already exists.'],
];
if (!isset($queries[$kind]) || $value === '') {
    http_response_code(400);
    echo json_encode(['available' => false, 'message' => 'Enter a valid value.']);
    exit;
}
[$sql, $message] = $queries[$kind];
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $value);
mysqli_stmt_execute($stmt);
$exists = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
echo json_encode(['available' => !$exists, 'message' => $exists ? $message : '']);
?>
