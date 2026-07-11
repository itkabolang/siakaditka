<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
$res = $db->query("SHOW COLUMNS FROM mahasiswa");
while($r = $res->fetch_assoc()) { echo $r['Field']."\n"; }
