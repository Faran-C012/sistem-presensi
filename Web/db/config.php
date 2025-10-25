<?php

date_default_timezone_set('asia/jakarta');
$conn = mysqli_connect('localhost', 'root', '', 'school_attendance');
if (!$conn) {
    die('koneksi bermasalah');
}

?>