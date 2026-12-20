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

if (!$guild_info["data"]["modules"]["moderation"]["enabled"]) {
?>

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-danger">
                        <div class="card-header">
                            Moderation
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Module Disabled</h4>
                                <p>The <strong>Moderation</strong> module must be enabled to access this page.</p>
                            </div>
                        </div>
                    </div>
                </div>
    		</div>
    	</div>
    </div>
</div>

<?php
} else {
?>


<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Slowmode
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Channel</h4>
                                <p>Select a channel to enable slowmode in.</p>
                                <div class="select-control">
                                    <select class="form-control" id="data_slowmode_channel" required>
                                        <option selected disabled>Select a Channel</option>
                                        <?php
                                            foreach ($guild_info["text_channels"] as $channel) {
                                                echo '<option value="' . $channel["id"] . '" style="color: #FFFFFF">#' . clean($channel["name"]) . '</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-6 col-12">
                                    <div tabindex="-1" role="group" style="padding-top: 30px">
                                        <h4 class="smalltitle">Interval</h4>
                                        <p>Select the amount of time for messages to be restricted to (in seconds).</p>
                                        <input id="data_slowmode_interval" type="number" class="form-control" placeholder="Enter Interval (seconds)" min="1" max="21600" required>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-12">
                                    <div tabindex="-1" role="group" style="padding-top: 30px">
                                        <h4 class="smalltitle">Duration</h4>
                                        <p>Select when slowmode should automatically be disabled (in minutes). Leave blank for none.</p>
                                        <input id="data_slowmode_duration" type="number" class="form-control" placeholder="Enter Duration (minutes) (optional)" min="0" max="525600">
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="padding-top: 30px">
                                <div class="col-12">
                                    <button class="btn btn-md btn-blurple m-0 px-3" onclick='add_slowmode()'>Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Channels
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Active Channels</h4>
                                <ul class="list-group">
                                    <?php
                                        $channelexists = 0;
                                        foreach ($guild_info["text_channels"] as $channel) {
                                            if ($channel["slowmode_delay"][0] != 0) {
                                                $channelexists = 1;
                                                echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                    <span>#' . clean($channel["name"]) . '</span>
                                                    <div>
                                                        <span class="badge" style="background-color: #2C2F33; margin-right: 15px">' . $channel["slowmode_delay"][1] . '</span>
                                                        <a href="#" onclick="javascript:update_data(\'slowmode/remove\', \'' . $channel["id"] . '\')" data-mdb-toggle="tooltip" title="Disable Slowmode"><i class="far fa-times-circle" style="font-size: 18px; color: #ff8686; "></i></a>
                                                    </div>
                                                  </li>';
                                            }
                                        }
                                        if (!$channelexists) {
                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                <span>No channels with slowmode enabled</span>
                                            </li>';
                                        }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
    		</div>
    	</div>
    </div>
</div>

<script>

function update_data(update, value) {
    $("#loady")[0].style.display = "";
    $("#contentbox")[0].style.display = "none";    
    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:update, value:value},
        success: function(response) {
            console.log(response);
            changePage("slowmode");
        }
    });
}

function add_slowmode() {
    if (!$("#data_slowmode_channel")[0].reportValidity()) { return; }
    if (!$("#data_slowmode_interval")[0].reportValidity()) { return; }
    if (!$("#data_slowmode_duration")[0].reportValidity()) { return; }
    if ($("#data_slowmode_duration")[0].value == "") { $("#data_slowmode_duration")[0].value = 0; }
    $("#loady")[0].style.display = "";
    $("#contentbox")[0].style.display = "none";    
    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"slowmode/add", channel:$("#data_slowmode_channel")[0].value, interval:$("#data_slowmode_interval")[0].value, duration:$("#data_slowmode_duration")[0].value},
        success: function(response) {
            console.log(response);
            changePage("slowmode");
        }
    });
}

</script>
<?php
}
?>