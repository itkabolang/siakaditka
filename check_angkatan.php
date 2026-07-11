<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
$res = $db->query("SELECT id, prodi_id, angkatan FROM mahasiswa LIMIT 5");
while($r = $res->fetch_assoc()) {
    print_r($r);
}
