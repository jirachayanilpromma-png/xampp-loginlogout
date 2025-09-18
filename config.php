<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname ="user_db";

$conn = new mysqli($host,$username,$password,$dbname);

if($conn->connect_error){
    die("การเชื่อมต่อล้มเหลว:" . $conn->connect_error);
}
$conn->set_charset("utf8");
?>