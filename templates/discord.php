<?php
/* Discord Oauth v.4.0
 * This file contains the core functions of the oauth2 script.
 * @author : MarkisDev
 * @copyright : https://markis.dev
 */

 # Starting session so we can store all the variables

# Setting the base url for API requests
$GLOBALS['base_url'] = "https://discord.com";

# A function to generate a random string to be used as state | (protection against CSRF)
function discord_gen_state()
{
    $_SESSION['state'] = bin2hex(openssl_random_pseudo_bytes(12));
    return $_SESSION['state'];
}

# A function to generate oAuth2 URL for logging in
function discord_url($clientid, $redirect, $scope)
{
    $state = discord_gen_state();
	return 'https://discordapp.com/oauth2/authorize?response_type=code&client_id=' . $clientid . '&redirect_uri=' . $redirect . '&scope=' . $scope . "&state=" . $state;
}

# A function to initialize and store access token in SESSION to be used for other requests
function discord_init($redirect_url, $client_id, $client_secret)
{
    $code = $_GET['code'];
    $state = $_GET['state'];
    # Check if $state == $_SESSION['state'] to verify if the login is legit | CHECK THE FUNCTION get_state($state) FOR MORE INFORMATION.
    $url = $GLOBALS['base_url'] . "/api/oauth2/token";
    $data = array(
    "client_id" => $client_id,
    "client_secret" => $client_secret,
    "grant_type" => "authorization_code",
    "code" => $code,
    "redirect_uri" => $redirect_url
    );
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($curl);
    curl_close($curl);
    $results = json_decode($response, true);
    $_SESSION['access_token'] = $results['access_token'];
}

# A function to get user information | (identify scope)
function discord_get_user()
{
    $cachedUser = cache_get('discord_get_user');
    if ($cachedUser !== false) {
        return $cachedUser;
    }
    
    $url = $GLOBALS['base_url'] . "/api/users/@me";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: Bearer ' . $_SESSION['access_token']);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    $results = json_decode($response, true);
    $_SESSION['user'] = $results;
    $_SESSION['username'] = $results['username'];
    $_SESSION['discrim'] = $results['discriminator'];
    $_SESSION['user_id'] = $results['id'];
    $_SESSION['user_avatar'] = $results['avatar'];
    
    cache_set('discord_get_user', $results);
    return $results;
}

# A function to get user guilds | (guilds scope)
function discord_get_guilds()
{
    $cachedGuilds = cache_get('discord_get_guilds');
    if ($cachedGuilds !== false) {
        return $cachedGuilds;
    }
    
    $url = $GLOBALS['base_url'] . "/api/users/@me/guilds";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: Bearer ' . $_SESSION['access_token']);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    $results = json_decode($response, true);
    
    cache_set('discord_get_guilds', $results);
    
    return $results;
}

# A function to fetch information on a single guild
function discord_get_guild($id)
{
    $cachedGuild = cache_get('discord_get_guild_' . $id);
    if ($cachedGuild !== false) {
        return $cachedGuild;
    }
    
    $url = $GLOBALS['base_url'] . "/api/guilds/$id";
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: Bearer ' . $_SESSION['access_token']);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    $results = json_decode($response, true);
    
    cache_set('discord_get_guild_' . $id, $results);
    
    return $results;
}

function discord_get_guild_user($id)
{
    $cachedUser = cache_get('discord_get_guild_user_' . $id);
    if ($cachedUser !== false) {
        return $cachedUser;
    }
    
    $url = $GLOBALS['base_url'] . "/api/guilds/$id/members/" . $_SESSION["user_id"];
    $headers = array ('Content-Type: application/x-www-form-urlencoded', 'Authorization: Bearer ' . $_SESSION['access_token']);
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($curl);
    curl_close($curl);
    $results = json_decode($response, true);
    
    cache_set('discord_get_guild_user_' . $id, $results);
    
    return $results;
}


# A function to verify if login is legit
function discord_check_state($state)
{
    if ($state == $_SESSION['state'])
    {
        return true;
    }
    else
    {
        # The login is not valid, so you should probably redirect them back to home page
        return false;
    }
}
?>