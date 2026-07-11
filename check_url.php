<?php
$db = new PDO('mysql:host=127.0.0.1;dbname=siakad', 'root', '');
$stmt = $db->query("SELECT pengaturan_value FROM pengaturan WHERE pengaturan_key='pddikti_url'");
echo "PDDIKTI URL: " . $stmt->fetchColumn() . "\n";
