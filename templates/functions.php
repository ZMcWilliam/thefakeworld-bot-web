<?php

function get_bot_db() {
    $db = mysqli_connect("206.189.208.34", 'tfw_lp', '94qcCEiLGxgm', 'thefakeworld');
    return $db;
}
function get_bot_high_db() {
    $db_hp = mysqli_connect("206.189.208.34", 'tfw_hp', 'tL63qHq4c5bJ', 'thefakeworld');
    return $db_hp;
}
function get_bot_data() {
    $db = get_bot_db();
    $data = $db->query("SELECT data FROM bot_stats WHERE id = '1'")->fetch_assoc();
    return $data["data"];
}
function clean($data)
{
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    $data = trim($data);
    return $data;
}