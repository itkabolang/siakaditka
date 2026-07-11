<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
$res = $db->query("SHOW CREATE TABLE users");
$row = $res->fetch_assoc();
echo $row['Create Table'];
