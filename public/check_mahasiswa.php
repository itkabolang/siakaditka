<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");

$res = $mysqli->query("SHOW COLUMNS FROM `mahasiswa`");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
?>
