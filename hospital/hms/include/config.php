<?php
mysqli_report(MYSQLI_REPORT_OFF);

$db_host = getenv('DB_HOST') ? getenv('DB_HOST') : (getenv('MYSQLHOST') ? getenv('MYSQLHOST') : 'localhost');
$db_user = getenv('DB_USER') ? getenv('DB_USER') : (getenv('MYSQLUSER') ? getenv('MYSQLUSER') : 'root');
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
$db_name = getenv('DB_NAME') ? getenv('DB_NAME') : (getenv('MYSQLDATABASE') ? getenv('MYSQLDATABASE') : 'hms');
$db_port = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : (getenv('MYSQLPORT') ? intval(getenv('MYSQLPORT')) : 3306);

$con = mysqli_init();
if ($con) {
    if ($db_host !== 'localhost' && $db_host !== '127.0.0.1') {
        mysqli_ssl_set($con, NULL, NULL, NULL, NULL, NULL);
        if (defined('MYSQLI_OPT_SSL_VERIFY_SERVER_CERT')) {
            mysqli_options($con, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
        }
        @mysqli_real_connect($con, $db_host, $db_user, $db_pass, $db_name, $db_port, NULL, MYSQLI_CLIENT_SSL);
    } else {
        @mysqli_real_connect($con, $db_host, $db_user, $db_pass, $db_name, $db_port);
    }
}

if (!$con || mysqli_connect_errno()) {
    $con = @mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
}
?>