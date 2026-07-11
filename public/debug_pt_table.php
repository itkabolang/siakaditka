<?php
$db = mysqli_connect('127.0.0.1', 'root', '', 'siakad');
$res = mysqli_query($db, "SHOW TABLES LIKE 'ref_perguruan_tinggi'");
var_dump(mysqli_num_rows($res));
