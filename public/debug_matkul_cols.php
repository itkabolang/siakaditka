<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");
$res = $mysqli->query("SHOW COLUMNS FROM mata_kuliah");
while($row = $res->fetch_assoc()) {
    print_r($row['Field'] . "\n");
}
