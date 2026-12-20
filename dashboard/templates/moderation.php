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
    <div class="row mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Moderation
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Logging Channel</h4>
                                <p>Set the channel in which moderation actions will be sent to.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" id="data_logchannel" required>
                                                <?php
                                                    $existing = 0;
                                                    
                                                    if ($guild_info["data"]["modules"]["moderation"]["modlog"] != 'None') {
                                                        $all_channels = array();
                                                        foreach ($guild_info["text_channels"] as $c) { array_push($all_channels, $c["id"]); }
                                                    
                                                        $currentchannel = strval($guild_info["data"]["modules"]["moderation"]["modlog"]);
                                                        if (in_array($currentchannel, $all_channels)) { $existing = $currentchannel; }
                                                    }
                                                    if (!$existing) { echo '<option selected disabled>Select a Channel</option>'; }
                                                    else { echo '<option disabled>Select a Channel</option>'; } 
                                                    foreach ($guild_info["text_channels"] as $channel) {
                                                        echo '<option ' . ($channel["id"] == $existing ? "selected" : "") . ' value="' . $channel["id"] . '" style="color: #FFFFFF">#' . clean($channel["name"]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>  
                                    <div class="col-md-2 m-b-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_logchannel")[0].reportValidity()) { return; }; update_data("moderation/logging_channel", $("#data_logchannel")[0].value)'>Update</button>
                                    </div>
                                </div>
                            </div>
                            <div tabindex="-1" role="group" style="padding-top: 30px">
                                <h4 class="smalltitle">Rules Channel</h4>
                                <p>Set the channel in which rules will be listed.<br><strong>Note:</strong> Use the <code>-rules resend</code> command to update existing rules</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" id="data_ruleschannel" required>
                                                <?php
                                                    $existing = 0;
                                                    
                                                    if ($guild_info["data"]["modules"]["moderation"]["rules"]["channel"] != 'None') {
                                                        $all_channels = array();
                                                        foreach ($guild_info["text_channels"] as $c) { array_push($all_channels, $c["id"]); }
                                                    
                                                        $currentchannel = strval($guild_info["data"]["modules"]["moderation"]["rules"]["channel"]);
                                                        if (in_array($currentchannel, $all_channels)) { $existing = $currentchannel; }
                                                    }
                                                    if (!$existing) { echo '<option selected disabled>Select a Channel</option>'; }
                                                    else { echo '<option disabled>Select a Channel</option>'; } 
                                                    foreach ($guild_info["text_channels"] as $channel) {
                                                        echo '<option ' . ($channel["id"] == $existing ? "selected" : "") . ' value="' . $channel["id"] . '" style="color: #FFFFFF">#' . clean($channel["name"]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>  
                                    <div class="col-md-2 m-b-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_ruleschannel")[0].reportValidity()) { return; }; update_data("moderation/rules_channel", $("#data_ruleschannel")[0].value)'>Update</button>
                                    </div>
                                </div>
                            </div>
                            <div tabindex="-1" role="group" style="padding-top: 30px">
                                <h4 class="smalltitle">Mute Role</h4>
                                <p>Set the role which will be added when a user is muted.</p>
                                <form method="post" action="?partial" data-async-form>
                                    <div class="row">
                                        <div class="col-xxl-10 col-md-9">
                                            <div class="select-control">
                                                <select class="form-control" name="muterole" id="data_muterole" onchange='this.style.color = document.getElementById("muterole-"+this.value).style.color' required>
                                                    <?php
                                                        $existing = 0;
                                                        
                                                        if ($guild_info["data"]["modules"]["moderation"]["rules"]["muterole"] != 'None') {
                                                            $all_roles = array();
                                                            foreach ($guild_info["roles"] as $r) { array_push($all_roles, $r["id"]); }
                                                        
                                                            $currentrole = strval($guild_info["data"]["modules"]["moderation"]["rules"]["muterole"]);
                                                            if (in_array($currentrole, $all_roles)) { $existing = $currentrole; }
                                                        }
                                                        if (!$existing) { echo '<option selected disabled>Select a Role</option>'; }
                                                        else { echo '<option disabled>Select a Role</option>'; } 
                                                        foreach (array_reverse($guild_info["roles"]) as $role) {
                                                            echo '<option ' . ($role["id"] == $existing ? "selected" : "") . ' value="' . $role["id"] . '" id="muterole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                            if ($role["id"] == $existing) { echo "<script>document.getElementById('data_muterole').style.color = '" . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . "'</script>"; }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>  
                                        <div class="col-md-2 m-b-2">
                                            <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_muterole")[0].reportValidity()) { return; }; update_data("moderation/mute_role", $("#data_muterole")[0].value)'>Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div tabindex="-1" role="group" style="padding-top: 30px">
                                <h4 class="smalltitle">Format</h4>
                                <p>Set the format in which rules will be displayed.<br><strong>Note:</strong> Use the <code>-rules resend</code> command to update existing rules</p>
                                <div class="row">
                                    <div class="col-12">
                                        <?php
                                            $existing = $guild_info["data"]["modules"]["moderation"]["rules"]["format"];

                                            $fmt_default = $existing == "default" ? "checked" : "";
                                            $fmt_compact = $existing == "compact" ? "checked" : "";
                                            $fmt_minimal = $existing == "compact_nocode" ? "checked" : "";
                                        ?>
                                        <div>
                                            <input type="radio" class="btn-check" name="format" id="fmt_default" onclick='update_data("moderation/format", "default")' <?php echo $fmt_default; ?>/>
                                            <label class="btn btn-darkblurple" for="fmt_default">Default</label>

                                            <input type="radio" class="btn-check" name="format" id="fmt_compact" onclick='update_data("moderation/format", "compact")' <?php echo $fmt_compact; ?>/>
                                            <label class="btn btn-darkblurple" for="fmt_compact">Compact</label>

                                            <input type="radio" class="btn-check" name="format" id="fmt_minimal" onclick='update_data("moderation/format", "compact_nocode")' <?php echo $fmt_minimal; ?>/>
                                            <label class="btn btn-darkblurple" for="fmt_minimal">Minimal</label>
                                        </div>
                                    </div>
                                </div>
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
            changePage("moderation");
        }
    });
}

</script>

<?php
}
?>