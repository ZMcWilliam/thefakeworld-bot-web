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

if (!$guild_info["data"]["modules"]["sticky_roles"]["enabled"] and !$guild_info["data"]["modules"]["autorole"]["enabled"]) {
?>

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-danger">
                        <div class="card-header">
                            Roles
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Modules Disabled</h4>
                                <p>The <strong>Sticky Roles</strong> module or <strong>Auto Role</strong> module must be enabled to access this page.</p>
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
                <div class="col-12 col-xl-6 <?php echo ((!$guild_info["data"]["modules"]["sticky_roles"]["enabled"] and !$guild_info["data"]["modules"]["autorole"]["enabled"]) ? "mx-auto" : ""); ?> doc-option" style="padding-bottom: 30px">
                    <?php
                    if (!$guild_info["data"]["modules"]["sticky_roles"]["enabled"]) {
                    ?>
                    <div class="card card-featured card-featured-danger">
                        <div class="card-header">
                            Sticky Roles
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Module Disabled</h4>
                                <p>The <strong>Sticky Roles</strong> module must be enabled to access this part of the page.</p>
                            </div>
                        </div>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Sticky Roles
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Add Sticky Role</h4>
                                <p>Select a role to be re-applied when a user leaves and re-joins the server.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" id="data_stickyrole" required onchange='this.style.color = document.getElementById("stickyrole-"+this.value).style.color'>
                                                <option selected disabled>Select a Role</option>
                                                <?php
                                                    foreach (array_reverse($guild_info["roles"]) as $role) {
                                                        echo '<option value="' . $role["id"] . '" id="stickyrole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_stickyrole")[0].reportValidity()) { return; }; update_data("roles/add_sticky", $("#data_stickyrole")[0].value)'>Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    if (!$guild_info["data"]["modules"]["autorole"]["enabled"]) {
                    ?>
                    <div class="card card-featured card-featured-danger" style="margin-top: 30px">
                        <div class="card-header">
                            Auto Role
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Module Disabled</h4>
                                <p>The <strong>Auto Role</strong> module must be enabled to access this part of the page.</p>
                            </div>
                        </div>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="card card-featured card-featured-info" style="margin-top: 30px">
                        <div class="card-header">
                            Auto Roles
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Set Auto Role</h4>
                                <p>Select a role to be added on join.</p>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" name="autorole" id="data_autorole" required onchange='this.style.color = document.getElementById("autorole-"+this.value).style.color'>
                                                <?php
                                                    $existing = 0;
                                                    
                                                    if ($guild_info["data"]["modules"]["autorole"]["role"] != 'None') {
                                                        $all_roles = array();
                                                        foreach ($guild_info["roles"] as $r) { array_push($all_roles, $r["id"]); }
                                                    
                                                        $currentrole = strval($guild_info["data"]["modules"]["autorole"]["role"]);
                                                        if (in_array($currentrole, $all_roles)) { $existing = $currentrole; }
                                                    }
                                                    if (!$existing) { echo '<option selected disabled>Select a Role</option>'; }
                                                    else { echo '<option disabled>Select a Role</option>'; } 
                                                    foreach (array_reverse($guild_info["roles"]) as $role) {
                                                        echo '<option ' . ($role["id"] == $existing ? "selected" : "") . ' value="' . $role["id"] . '" id="autorole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                        if ($role["id"] == $existing) { echo "<script>document.getElementById('data_autorole').style.color = '" . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . "'</script>"; }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_autorole")[0].reportValidity()) { return; }; update_data("roles/set_auto", $("#data_autorole")[0].value)'>Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                </div>
                <?php
                if ($guild_info["data"]["modules"]["sticky_roles"]["enabled"]) {
                ?>
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Sticky Roles
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Current Sticky Roles</h4>
                                <ul class="list-group">
                                    <?php
                                        $currentroles = $guild_info["data"]["modules"]["sticky_roles"]["roles"];
                                        $validroles = array();
                                        foreach ($currentroles as $role) {
                                            if (isset($guild_info["roles"][strval($role)])) {
                                                $validroles[$role] = $guild_info["roles"][strval($role)];
                                            }
                                        }

                                        usort($validroles, function ($item1, $item2) {
                                            return $item1['position'] <=> $item2['position'];
                                        });
                                        
                                        foreach ($validroles as $roleid=>$role) {
                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                <span style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</span>
                                                <div>
                                                <a href="#" onclick="javascript:update_data(\'roles/rem_sticky\', \'' . $role["id"] . '\')" data-mdb-toggle="tooltip" title="Delete Sticky Role"><i class="far fa-times-circle" style="font-size: 18px; color: #ff8686; "></i></a>
                                                </div>
                                            </li>';
                                        }
                                        if ($validroles == array()) {
                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                <span>No sticky roles</span>
                                            </li>';
                                        }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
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
            changePage("roles");
        }
    });
}

</script>

<?php
}
?>