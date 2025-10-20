<?php

date_default_timezone_set('asia/jakarta');
$conn = mysqli_connect('localhost', 'root', '', 'presensi_db');
if (!$conn) {
    die('koneksi bermasalah');
}

?>