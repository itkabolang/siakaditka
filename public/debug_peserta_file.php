<?php
$url = 'http://103.163.138.38:8100/ws/live2.php';
$username = '082006';
$password = 'itka2024';

function req($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

$tokenData = req($url, ['act' => 'GetToken', 'username' => $username, 'password' => $password]);
$token = $tokenData['data']['token'];

$data = req($url, ['act' => 'GetListKelasKuliah', 'token' => $token, 'filter' => "id_semester='20221'", 'order' => '', 'limit' => 2, 'offset' => 0]);
file_put_contents(__DIR__ . '/debug_peserta_out.txt', print_r($data['data'], true));
