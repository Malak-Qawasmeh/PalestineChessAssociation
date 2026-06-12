<?php
session_start();
error_reporting(0);
date_default_timezone_set('Asia/Jerusalem');
$localhost = "localhost";
$user = "root";
$dbname = "chess";
$password="";
$connect = new mysqli($localhost, $user, $password, $dbname);
$connect->set_charset('utf8mb4');
$connect->query("SET collation_connection =utf8mb4_unicode_ci");
if ($connect->connect_error) {
    die("Connect Error" . $connect->connect_error);
}


?>
