<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$db->query("DELETE FROM migrations WHERE class = 'App\\\\Database\\\\Migrations\\\\AddFeederFieldsToMahasiswaTable'");

echo "Deleted migration record.\n";
