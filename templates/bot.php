<?php
require_once dirname(__DIR__) . '/config/Config.php';

function bot_post($url, $data) {
    $headers = array ('Content-Type: application/json', 'Authorization: ' . Config::getBotApiToken());
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, Config::getBotApiBaseUrl() . $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    $response = curl_exec($curl);
    $info = curl_getinfo($curl);
    curl_close($curl);
    return array($response, $info);
}

function bot_get_guilds() {
    $url = Config::getBotApiBaseUrl() . "/api/guilds/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . Config::getBotApiToken());
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

function bot_get_guild($guildid) {
    $url = Config::getBotApiBaseUrl() . "/api/guilds/" . $guildid . "/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . Config::getBotApiToken());
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

function bot_get_d_user_info($userid) {
    $url = Config::getBotApiBaseUrl() . "/api/d_users/" . $userid . "/" . "information" . "/";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: ' . Config::getBotApiToken());
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}