<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");

$res = $mysqli->query("SELECT * FROM fakultas");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
