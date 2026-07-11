<?php
$db = new mysqli('localhost', 'root', '', 'siakad');
$res = $db->query("SELECT id, nim, HEX(nim) as hex_nim FROM mahasiswa WHERE id=111");
print_r($res->fetch_assoc());
