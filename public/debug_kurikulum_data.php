<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siakad");
$res = $mysqli->query("SELECT * FROM pengaturan");
$settings = [];
while($row = $res->fetch_assoc()) {
    $settings[$row['pengaturan_key']] = $row['pengaturan_value'];
}
$url = $settings['pddikti_url'];
$username = $settings['pddikti_username'];
$password = $settings['pddikti_password'];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
$payload = json_encode(['act' => 'GetToken', 'username' => $username, 'password' => $password]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
$result = json_decode(curl_exec($ch), true);
$token = $result['data']['token'];

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['act' => 'GetKurikulum', 'token' => $token, 'limit' => 1]));
$kur = json_decode(curl_exec($ch), true);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['act' => 'GetListMataKuliah', 'token' => $token, 'limit' => 1]));
$mk = json_decode(curl_exec($ch), true);

echo json_encode(['kurikulum' => $kur['data'][0] ?? null, 'mata_kuliah' => $mk['data'][0] ?? null], JSON_PRETTY_PRINT);
