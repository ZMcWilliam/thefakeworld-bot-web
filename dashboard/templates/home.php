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

if (isset($_SESSION["guild_info"]) and !isset($_GET["s"]) and false) { 
    $guild_info = $_SESSION["guild_info"]; 
} else {
    $guild_info_str = bot_get_guild($_GET["g"]);
    $guild_info = json_decode($guild_info_str, true);
    if ($guild_info) { $_SESSION["guild_info"] = $guild_info; }
}

$data = Config::getBotLowDB()->query("SELECT data FROM bot_data WHERE id = 'commands'")->fetch_assoc();
$categories = json_decode($data["data"], true);

?>

<script>
function swap_cmd_page(page) {
    module_pages = document.getElementsByClassName("modulepage");
    for (i=0; i < module_pages.length; i++) {
        if (module_pages[i].getAttribute("modulepage") == page) {
            module_pages[i].style.display = "";
        } else {
            module_pages[i].style.display = "none";
        }
    }
}
function toggle_cmd(cmdname) {
    cmd = document.getElementById("cmd-card-" + cmdname);

    if (document.getElementById("cmd-switch-" + cmdname).checked) {
        cmd.classList.add("card-featured-success");
        cmd.classList.remove("card-featured-danger");
    } else {
        cmd.classList.remove("card-featured-success");
        cmd.classList.add("card-featured-danger");
    }
}
function toggle_module(modulename) {
    cmd = document.getElementById("module-card-" + modulename);

    if (document.getElementById("module-switch-" + modulename).checked) {
        cmd.classList.add("card-featured-success");
        cmd.classList.remove("card-featured-danger");
    } else {
        cmd.classList.remove("card-featured-success");
        cmd.classList.add("card-featured-danger");
    }
}
</script>

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
            <div class="container" style="padding-bottom: 22px">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-5 g-2 g-lg-3" style="background-color: #353A40; border-radius: 0.25rem; text-align: center">
                    <div class="col homeinfo-col"><strong>Region:</strong> <?php echo $guild_info["region"]; ?></div>
                    <div class="col homeinfo-col"><strong>Categories:</strong> <?php echo $guild_info["count_categories"]; ?></div>
                    <div class="col homeinfo-col"><strong>Text Channels:</strong> <?php echo $guild_info["count_text_channels"]; ?></div>
                    <div class="col homeinfo-col"><strong>Voice Channels:</strong> <?php echo $guild_info["count_voice_channels"]; ?></div>
                    <div class="col homeinfo-col"><strong>Roles:</strong> <?php echo $guild_info["count_roles"]; ?></div>
                </div>
            </div>
            <div class="container" style="padding-bottom: 22px">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-1 row-cols-xxl-4 g-2 g-lg-3">
                    <div class="col">
                        <div class="card card-featured card-featured-success">
                            <div class="card-header">
                                Server Settings
                            </div>
                            <div class="card-content">
                                <div class="card-text" style="margin-bottom: 10px; color: #BBB">
                                    <?php
                                        $modrole = (isset($guild_info["roles"][$guild_info["data"]["settings"]["mod_role"]]) ? 'info">@' . clean($guild_info["roles"][$guild_info["data"]["settings"]["mod_role"]]["name"]) : 'danger">Not Configured');
                                        $adminrole = (isset($guild_info["roles"][$guild_info["data"]["settings"]["admin_role"]]) ? 'info">@' . clean($guild_info["roles"][$guild_info["data"]["settings"]["admin_role"]]["name"]) : 'danger">Not Configured');
                                        echo 'Setup: <span class="text-' . ($guild_info["data"]["settings"]["setup"] ? 'success">Yes' : 'danger">No') . '</span>
                                              <br>Mod Role: <span class="text-' . $modrole . '</span>
                                              <br>Admin Role: <span class="text-' . $adminrole . '</span>
                                              <br>Prefixes: <span class="text-light">' . count($guild_info["data"]["settings"]["prefixes"]) . '/5</span>
                                              <br>Ignored Users: <span class="text-light">' . count($guild_info["data"]["settings"]["ignores"]["users"]) . '</span>
                                              <br>Ignored Roles: <span class="text-light">' . count($guild_info["data"]["settings"]["ignores"]["roles"]) . '</span>
                                              <br>Ignored Channels: <span class="text-light">' . count($guild_info["data"]["settings"]["ignores"]["channels"]) . '</span>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card card-featured card-featured-success">
                            <div class="card-header">
                                Moderation Settings
                            </div>
                            <div class="card-content">
                                <div class="card-text" style="margin-bottom: 10px; color: #BBB">
                                    <?php
                                        $modlog = (isset($guild_info["text_channels"][$guild_info["data"]["modules"]["moderation"]["modlog"]]) ? 'info">#' . clean($guild_info["text_channels"][$guild_info["data"]["modules"]["moderation"]["modlog"]]["name"]) : 'danger">Not Configured');
                                        $ruleschannel = (isset($guild_info["text_channels"][$guild_info["data"]["modules"]["moderation"]["rules"]["channel"]]) ? 'info">#' . clean($guild_info["text_channels"][$guild_info["data"]["modules"]["moderation"]["rules"]["channel"]]["name"]) : 'danger">Not Configured');
                                        $muterole = (isset($guild_info["roles"][$guild_info["data"]["modules"]["moderation"]["rules"]["muterole"]]) ? 'info">@' . clean($guild_info["roles"][$guild_info["data"]["modules"]["moderation"]["rules"]["muterole"]]["name"]) : 'danger">Not Configured');
                                        echo 'Cases: <span class="text-light">' . count($guild_info["data"]["modules"]["moderation"]["actions"]) . '</span>
                                              <br>Rules: <span class="text-light">' . count($guild_info["data"]["modules"]["moderation"]["rules"]["rules"]) . '</span>
                                              <br>Format: <span class="text-light">' . $guild_info["data"]["modules"]["moderation"]["rules"]["format"] . '</span>
                                              <br>Modlog: <span class="text-' . $modlog . '</span>
                                              <br>Rules Channel: <span class="text-' . $ruleschannel . '</span>
                                              <br>Mute Role: <span class="text-' . $muterole . '</span>
                                              <br>Slowmode Channels: <span class="text-light">' . count($guild_info["data"]["modules"]["moderation"]["slowmode"]) . '</span>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card card-featured card-featured-success">
                            <div class="card-header">
                                Welcomer Settings
                            </div>
                            <div class="card-content">
                                <div class="card-text" style="margin-bottom: 10px; color: #BBB">
                                    <?php
                                        $welcomechannel = (isset($guild_info["text_channels"][$guild_info["data"]["modules"]["welcomer"]["Channel"]]) ? 'info">#' . clean($guild_info["text_channels"][$guild_info["data"]["modules"]["welcomer"]["Channel"]]["name"]) : 'danger">Not Configured');
                                        echo 'Channel: <span class="text-' . $welcomechannel . '</span>
                                              <br>Embed: <span class="text-' . ($guild_info["data"]["modules"]["welcomer"]["Embed"] ? 'success">Enabled' : 'danger">Disabled') . '</span>
                                              <br>Join Messages: <span class="text-' . ($guild_info["data"]["modules"]["welcomer"]["join"] ? 'success">Enabled' : 'danger">Disabled') . '</span>
                                              <br>Leave Messages: <span class="text-' . ($guild_info["data"]["modules"]["welcomer"]["leave"] ? 'success">Enabled' : 'danger">Disabled') . '</span>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card card-featured card-featured-success">
                            <div class="card-header">
                                Other Settings
                            </div>
                            <div class="card-content">
                                <div class="card-text" style="margin-bottom: 10px; color: #BBB">
                                    <?php
                                        $autorole = (isset($guild_info["roles"][$guild_info["data"]["modules"]["autorole"]["role"]]) ? 'info">@' . clean($guild_info["roles"][$guild_info["data"]["modules"]["autorole"]["role"]]["name"]) : 'danger">Not Configured');
                                        echo 'Auto Role: <span class="text-' . $autorole . '</span>
                                              <br>Sticky Roles: <span class="text-light">' . count($guild_info["data"]["modules"]["sticky_roles"]["roles"]) . '</span>';
                                              // <br>Active Giveaways: <span class="text-light">' . count($guild_info["data"]["modules"]["moderation"]["sticky_roles"]["roles"]) . '</span>
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                                    $c = 1;
                                    foreach (array_reverse($loglist) as $logentry) {
                                        if ($c > 20) { break; }
                                        echo $logentry;
                                        $c += 1;
                                    }
                                ?>
                                <tr>
                                    <td colspan=3>View all logs <a id="sidebaritem-commands" class="sidebarsubitem" href="/manage/487561377511243776/logs" onclick="changePage('logs'); return false;" style="color: #86ACFF">Here</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    	</div>
    </div>
</div>
