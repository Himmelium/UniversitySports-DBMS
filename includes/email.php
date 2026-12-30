<?php
function email_in_use($conn, $email)
{
    $stmt = mysqli_prepare($conn, 'SELECT 1 FROM email_registry WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}
?>
