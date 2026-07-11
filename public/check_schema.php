<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");

$res = $mysqli->query("SHOW TABLES");
echo "Tables:\n";
while($row = $res->fetch_row()) {
    echo $row[0] . "\n";
}
?>
