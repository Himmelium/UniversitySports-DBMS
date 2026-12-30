<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_tournament.php');
    exit;
}
function valid_date(string $value): bool {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}
$name = trim($_POST['name'] ?? '');
$sport_id = filter_var($_POST['sport_id'] ?? null, FILTER_VALIDATE_INT);
$deadline = trim($_POST['registration_deadline'] ?? '');
$start = trim($_POST['start_date'] ?? '');
$end = trim($_POST['end_date'] ?? '');
$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Dhaka')))->format('Y-m-d');
$max_raw = trim($_POST['maximum_teams'] ?? '');
$maximum_teams = $max_raw === '' ? null : filter_var($max_raw, FILTER_VALIDATE_INT);
if ($name === '' || strlen($name) > 150 || !$sport_id
    || !valid_date($deadline) || !valid_date($start) || !valid_date($end)
    || $deadline <= $today || $start <= $deadline || $end <= $deadline || $end < $start
    || ($max_raw !== '' && ($maximum_teams === false || $maximum_teams < 2 || $maximum_teams > 65535))) {
    $_SESSION['message'] = 'Deadline must be after today. Start and end must be after the deadline, and end must be on or after start. Check the name and team limit.';
    header('Location: add_tournament.php');
    exit;
}
$name_check = mysqli_prepare($conn, 'SELECT 1 FROM tournaments WHERE LOWER(TRIM(name)) = LOWER(?) LIMIT 1');
mysqli_stmt_bind_param($name_check, 's', $name);
mysqli_stmt_execute($name_check);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($name_check))) {
    $_SESSION['message'] = 'A tournament with this name already exists.';
    header('Location: add_tournament.php');
    exit;
}
$sport_check = mysqli_prepare($conn, "SELECT sport_id FROM sports WHERE sport_id = ? AND is_active = 1 AND sport_type = 'Team'");
mysqli_stmt_bind_param($sport_check, 'i', $sport_id);
mysqli_stmt_execute($sport_check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($sport_check))) {
    $_SESSION['message'] = 'Choose an active team sport.';
    header('Location: add_tournament.php');
    exit;
}
$clash = mysqli_prepare($conn, "SELECT 1 FROM tournaments WHERE sport_id = ? AND start_date <= ? AND end_date >= ? LIMIT 1");
mysqli_stmt_bind_param($clash, 'iss', $sport_id, $end, $start);
mysqli_stmt_execute($clash);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($clash))) {
    $_SESSION['message'] = 'The selected dates overlap another tournament for this sport.';
    header('Location: add_tournament.php');
    exit;
}
$admin_login_id = $_SESSION['login_id'];
$maximum_teams_value = $maximum_teams === null ? null : (string) $maximum_teams;
$sql = 'INSERT INTO tournaments (name, sport_id, start_date, end_date, registration_deadline, maximum_teams, admin_login_id) VALUES (?, ?, ?, ?, ?, ?, ?)';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sisssss', $name, $sport_id, $start, $end, $deadline, $maximum_teams_value, $admin_login_id);
try {
    mysqli_stmt_execute($stmt);
    $_SESSION['message'] = 'Tournament added.';
    header('Location: show_tournaments.php');
} catch (mysqli_sql_exception $error) {
    $_SESSION['message'] = $error->getCode() === 1062
        ? 'A tournament with this name already exists.'
        : 'Could not add tournament. Check its details.';
    header('Location: add_tournament.php');
}
exit;
?>
