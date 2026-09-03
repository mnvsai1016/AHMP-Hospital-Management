<?php
$db_host = getenv('DB_HOST') ? getenv('DB_HOST') : (getenv('MYSQLHOST') ? getenv('MYSQLHOST') : 'localhost');
$db_user = getenv('DB_USER') ? getenv('DB_USER') : (getenv('MYSQLUSER') ? getenv('MYSQLUSER') : 'root');
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
$db_name = getenv('DB_NAME') ? getenv('DB_NAME') : (getenv('MYSQLDATABASE') ? getenv('MYSQLDATABASE') : 'hms');
$db_port = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : (getenv('MYSQLPORT') ? intval(getenv('MYSQLPORT')) : 3306);

$con = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>