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
$payload = json_encode([
    'act' => 'GetToken',
    'username' => $username,
    'password' => $password
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$result = json_decode(curl_exec($ch), true);
$token = $result['data']['token'];

$payload2 = json_encode([
    'act' => 'GetDetailDosen',
    'token' => $token,
    'limit' => 5
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload2);
$res2 = curl_exec($ch);
echo "GetDetailDosen:\n";
echo substr($res2, 0, 1000);

$payload3 = json_encode([
    'act' => 'GetListDosen',
    'token' => $token,
    'limit' => 5
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload3);
$res3 = curl_exec($ch);
echo "\n\nGetListDosen:\n";
echo substr($res3, 0, 1000);
?>
