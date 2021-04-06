<?php
$bot_base = "http://173.214.172.36:8000";
$bot_token = "cta0zkeqxVoXAQi87JE8iWMmqR6HSoTX";

function bot_post($url, $data) {
    global $bot_base;
    global $bot_token;
    $headers = array ('Content-Type: application/json', 'Authorization: ' . $bot_token);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $bot_base . $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    $response = curl_exec($curl);
    $info = curl_getinfo($curl);
    curl_close($curl);
    return array($response, $info);
}

function bot_get_guilds() {
    global $bot_base;
    global $bot_token;
    $url = $bot_base . "/api/guilds/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . $bot_token);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

function bot_get_guild($guildid) {
    global $bot_base;
    global $bot_token;
    $url = $bot_base . "/api/guilds/" . $guildid . "/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . $bot_token);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

function bot_get_d_user_info($userid) {
    global $bot_base;
    global $bot_token;
    $url = $bot_base . "/api/d_users/" . $userid . "/" . "information" . "/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . $bot_token);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}