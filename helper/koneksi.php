<?php

$host = "localhost";
$username = "root";
$password = "";
$db = "wav4";

$koneksi = mysqli_connect($host, $username, $password, $db) or die("GAGAL");

$base_url = "http://localhost/wa/";
date_default_timezone_set('Asia/Jakarta');
