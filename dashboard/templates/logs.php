<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

if (!isset($_SESSION["access_token"])) { 
    redirect("/login"); 
    die();
}

if (!isset($_GET["g"])) {
    redirect("/servers"); 
    die();
}

$servers = discord_get_guilds();
$valid = false;
foreach ($servers as $svr=>$svrc) {
    if (strval($svrc["id"]) == $_GET["g"]) {$valid = true; break; }
}
if (!$valid and ($_SESSION["user_id"] != 280618116566745088)) {
    redirect("https://discord.com/oauth2/authorize?&client_id=398344371201769473&scope=bot+applications.commands&permissions=473296081&guild_id=" . urlencode($_GET["g"]) . "&response_type=code&redirect_uri=https://bot.thefakeworld.net/login.php");
    die();
}

if (isset($_SESSION["guild_info"]) and !isset($_GET["s"])) { 
    $guild_info = $_SESSION["guild_info"]; 
} else {
    $guild_info_str = bot_get_guild($_GET["g"]);
    $guild_info = json_decode($guild_info_str, true);
    $_SESSION["guild_info"] = $guild_info;
}

?>

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
            <div class="container" style="padding-bottom: 22px">
                <div class="card card-featured card-featured-info">
                    <div class="card-header">
                        Dashboard Logs
                    </div>
                    <div class="card-content">
                        <table class="table table-striped table-xs mb-0 table-dark dashlogs" style="--bs-table-striped-bg: #303337; background-color: #2c2f33; font-size: 13px">
                            <tbody>
                                <?php 
                                    if (count($guild_info["data"]["logs"]["dashboard"]) <= 0) {
                                        echo '<tr><td>No logs</td></tr>';
                                    }

                                    $loglist = [];
                                    foreach ($guild_info["data"]["logs"]["dashboard"] as $dlogtime=>$dlog) {
                                        array_push($loglist, '<tr>
                                            <td class="time">' . gmdate("j M Y G:i", $dlogtime) . '</td>
                                            <td>' . clean($dlog["user"]["name"]) . ' (<code>' . $dlog["user"]["id"] . '</code>)</td>
                                            <td>' . clean($dlog["info"]) . '</td>
                                        </tr>');   
                                    }
                                    foreach (array_reverse($loglist) as $logentry) {
                                        echo $logentry;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    	</div>
    </div>
</div>
