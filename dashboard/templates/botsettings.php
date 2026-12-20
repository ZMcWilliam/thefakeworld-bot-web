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
    		<div class="row">
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Bot Settings
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Nickname</h4>
                                <p>Set the bot's display name in the server.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <input id="data_nickname" type="text" class="form-control" <?php $nick = $guild_info["members"]["398344371201769473"]["nick"]; if ($nick) { echo 'value="' . clean($nick) . '" '; } ?>placeholder="TheFakeWorld" pattern=".{1,32}" maxlength="32" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_nickname")[0].reportValidity()) { return; }; update_data("nickname", $("#data_nickname")[0].value)'>Update</button>
                                    </div>
                                </div>
                            </div>
                            <div tabindex="-1" role="group" style="padding-top: 30px">
                                <h4 class="smalltitle">Control Roles</h4>
                                <p>Set the admin and mod roles for the server.<br>These handle who is able to use specific commands on the bot.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span class="selecttitle">Mod Role</span>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="selecttitle">Admin Role</span>
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="col-md-2 m-b-2"></div>
                                </div>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="select-control">
                                                    <select class="form-control" id="data_mod_role" onchange='this.style.color = document.getElementById("modrole-"+this.value).style.color' required>
                                                        <?php
                                                            $existing = 0;

                                                            if ($guild_info["data"]["settings"]["mod_role"] != 0) {
                                                                $all_roles = array();
                                                                foreach ($guild_info["roles"] as $r) { array_push($all_roles, $r["id"]); }
                                                            
                                                                $currentrole = strval($guild_info["data"]["settings"]["mod_role"]);
                                                                if (in_array($currentrole, $all_roles)) { $existing = $currentrole; }
                                                            }
                                                            if (!$existing) { echo '<option selected disabled>Select a Role</option>'; }
                                                            else { echo '<option disabled>Select a Role</option>'; } 
                                                            foreach (array_reverse($guild_info["roles"]) as $role) {
                                                                echo '<option ' . ($role["id"] == $existing ? "selected" : "") . ' value="' . $role["id"] . '" id="modrole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                                if ($role["id"] == $existing) { echo "<script>document.getElementById('data_mod_role').style.color = '" . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . "'</script>"; }
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="select-control">
                                                    <select class="form-control" id="data_admin_role" onchange='this.style.color = document.getElementById("adminrole-"+this.value).style.color' required>
                                                        <?php
                                                            $existing = 0;

                                                            if ($guild_info["data"]["settings"]["admin_role"] != 0) {
                                                                $all_roles = array();
                                                                foreach ($guild_info["roles"] as $r) { array_push($all_roles, $r["id"]); }
                                                            
                                                                $currentrole = strval($guild_info["data"]["settings"]["admin_role"]);
                                                                if (in_array($currentrole, $all_roles)) { $existing = $currentrole; }
                                                            }
                                                            if (!$existing) { echo '<option selected disabled>Select a Role</option>'; }
                                                            else { echo '<option disabled>Select a Role</option>'; } 
                                                            foreach (array_reverse($guild_info["roles"]) as $role) {
                                                                echo '<option ' . ($role["id"] == $existing ? "selected" : "") . ' value="' . $role["id"] . '" id="adminrole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                                if ($role["id"] == $existing) { echo "<script>document.getElementById('data_admin_role').style.color = '" . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . "'</script>"; }
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="col-md-2 m-b-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick="update_controlroles()">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Prefixes
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Custom Prefixes</h4>
                                <p>Configure custom prefixes that the bot will respond to.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <?php 
                                            if (count($guild_info["data"]["settings"]["prefixes"]) < 5) {
                                                echo '<input id="data_add_prefix" type="text" class="form-control" placeholder="Enter a new prefix" maxlength="5" required>';
                                            } else {
                                                echo '<input type="text" class="form-control" placeholder="Prefix limit reached (5)" disabled>';
                                            }
                                        ?>
                                    </div>
                                    <div class="col-md-2">
                                        <?php 
                                            if (count($guild_info["data"]["settings"]["prefixes"]) < 5) {
                                                echo '<button class="btn btn-md btn-blurple m-0 px-3" onclick=\'if (!$("#data_add_prefix")[0].reportValidity()) { return; }; update_data("add_prefix", $("#data_add_prefix")[0].value)\'>Add</button>';
                                            }
                                        ?>
                                    </div>
                                </div>
                                <br><br>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <ul class="list-group">
                                            <?php
                                                if (count($guild_info["data"]["settings"]["prefixes"]) <= 0) {
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">-</li>';
                                                }
                                                foreach ($guild_info["data"]["settings"]["prefixes"] as $prefix) {
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">' . clean($prefix);
                                                        echo '<a href="#" onclick="javascript:update_data(\'remove_prefix\', \'' . clean($prefix) . '\')" data-mdb-toggle="tooltip" title="Delete Prefix"><i class="fas fa-trash-alt" style="font-size: 18px; color: #ff8686;"></i></a>';
                                                    echo '</li>';
                                                }
                                            ?>
                                            <li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                <span style="color: #7289DA">@TheFakeWorld</span>
                                                <i class="fas fa-info-circle" style="font-size: 18px; color: #86ACFF;" data-mdb-toggle="tooltip" title="Mentioning the bot will always work as a prefix"></i>
                                            </li>
                                        </ul>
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
            changePage("botsettings");
        }
    });
}

function update_controlroles() {
    if (!$("#data_mod_role")[0].reportValidity()) { return; }
    if (!$("#data_admin_role")[0].reportValidity()) { return; }
    $("#loady")[0].style.display = "";
    $("#contentbox")[0].style.display = "none";    
    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"control_roles", mod_role:$("#data_mod_role")[0].value, admin_role:$("#data_admin_role")[0].value},
        success: function(response) {
            console.log(response);
            changePage("botsettings");
        }
    });
}

</script>