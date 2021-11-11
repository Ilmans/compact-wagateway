<?php
// source code by ilman sunanuddin
// documentasi https:/m-pedia.id
$host = "localhost";
$username = "root";
$password = "";
$db = "wav4";
//error_reporting(0);
$koneksi = mysqli_connect($host, $username, $password, $db) or die("GAGAL");
$koneksi->set_charset('utf8mb4');
$base_url = "http://localhost/wagw-mpedia-v4/";
date_default_timezone_set('Asia/Jakarta');
