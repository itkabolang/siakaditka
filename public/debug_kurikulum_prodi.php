<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");
$res = $mysqli->query("SELECT id, nama_kurikulum, id_program_studi FROM kurikulum");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
