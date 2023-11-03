<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/bot.php";

function get_bot_db() {
    $db = mysqli_connect("173.214.172.36", 'tfw_lp', '94qcCEiLGxgm', 'thefakeworld');
    return $db;
}
function get_bot_high_db() {
    $db_hp = mysqli_connect("173.214.172.36", 'tfw_hp', 'tL63qHq4c5bJ', 'thefakeworld');
    return $db_hp;
}
function get_bot_data() {
    $db = get_bot_db();
    $data = $db->query("SELECT data FROM bot_data WHERE id = 'stats'")->fetch_assoc();
    return $data["data"];
}
function get_bot_guilds() {
    $db = get_bot_db();
    $data = $db->query("SELECT data FROM bot_data WHERE id = 'guilds'")->fetch_assoc();
    return $data["data"];
}

function clean($data)
{
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    $data = trim($data);
    return $data;
}
function redirect($url)
{
    if (!headers_sent())
    {    
        header('Location: '.$url);
        exit;
        }
    else
        {  
        echo '<script type="text/javascript">';
        echo 'window.location.href="'.$url.'";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url='.$url.'" />';
        echo '</noscript>';
        exit;
    }
}
function is_animated($avatar)
{
	$ext = substr($avatar, 0, 2);
	if ($ext == "a_")
	{
		return ".gif";
	}
	else
	{
		return ".png";
	}
}
function _statustext($code = 0) {
	
	// List of HTTP status codes.
	$statuslist = array(
		'100' => 'Continue',
		'101' => 'Switching Protocols',
		'200' => 'OK',
		'201' => 'Created',
		'202' => 'Accepted',
		'203' => 'Non-Authoritative Information',
		'204' => 'No Content',
		'205' => 'Reset Content',
		'206' => 'Partial Content',
		'300' => 'Multiple Choices',
		'302' => 'Found',
		'303' => 'See Other',
		'304' => 'Not Modified',
		'305' => 'Use Proxy',
		'400' => 'Bad Request',
		'401' => 'Unauthorized',
		'402' => 'Payment Required',
		'403' => 'Forbidden',
		'404' => 'Not Found',
		'405' => 'Method Not Allowed',
		'406' => 'Not Acceptable',
		'407' => 'Proxy Authentication Required',
		'408' => 'Request Timeout',
		'409' => 'Conflict',
		'410' => 'Gone',
		'411' => 'Length Required',
		'412' => 'Precondition Failed',
		'413' => 'Request Entity Too Large',
		'414' => 'Request-URI Too Long',
		'415' => 'Unsupported Media Type',
		'416' => 'Requested Range Not Satisfiable',
		'417' => 'Expectation Failed',
		'500' => 'Internal Server Error',
		'501' => 'Not Implemented',
		'502' => 'Bad Gateway',
		'503' => 'Service Unavailable',
		'504' => 'Gateway Timeout',
		'505' => 'HTTP Version Not Supported'
	);

	// Caste the status code to a string.
	$code = (string)$code;

	// Determine if it exists in the array.
	if(array_key_exists($code, $statuslist) ) {
	
		// Return the status text
		return $statuslist[$code];
	
	} else {
		
		// If it doesn't exists, degrade by returning the code.
		return $code;
	
	}

}

function cache_get($key) {
    // Check if the cache exists and is still valid
    if (isset($_SESSION['cache'][$key])) {
        $cachedData = $_SESSION['cache'][$key];
        $currentTime = time();
        // Check if the cache has expired
        if ($currentTime - $cachedData['timestamp'] < 300) { // 5 minutes * 60 seconds
            return $cachedData['data'];
        }
    }
    return false;
}

function cache_set($key, $data) {
    $_SESSION['cache'][$key] = [
        'timestamp' => time(),
        'data' => $data
    ];
}