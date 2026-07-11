<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
$res = $db->query("SHOW COLUMNS FROM program_studi");
while($r = $res->fetch_assoc()) { echo $r['Field']."\n"; }
