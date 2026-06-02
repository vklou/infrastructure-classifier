<?php
$api_key = 'AIzaSyAQ.Ab8RN6J_-FrAx05uuw2w4fduI8z6DdOnV_WyDWkniPhdXuR0Jg';

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $api_key;

$data = [
    'contents' => [[
        'parts' => [['text' => 'قل مرحبا']]
    ]]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
curl_close($ch);

echo $response;