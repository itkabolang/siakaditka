<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
$res = $db->query("SELECT * FROM roles");
while($r = $res->fetch_assoc()) { print_r($r); }
