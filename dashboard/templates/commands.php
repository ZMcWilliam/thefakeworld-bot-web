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

    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"command/toggle", command:cmdname, value:(document.getElementById("cmd-switch-" + cmdname).checked ? "1" : "0")},
        success: function(response) {
            console.log(response);
        }
    });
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

    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"module/toggle", module:modulename, value:(document.getElementById("module-switch-" + modulename).checked ? "1" : "0")},
        success: function(response) {
            console.log(response);
        }
    });
}
</script>

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
            <div class="container">
                <div class="row" style="padding-bottom: 22px">
                    <div class="col-12">
                        <div>
                            <input type="radio" class="btn-check" name="cmd_sort" id="cmd_sort_settings" onclick="swap_cmd_page('settings')" autocomplete="off" checked/>
                            <label class="btn btn-darkblurple" for="cmd_sort_settings">Settings</label>

                            <?php
                                $i = 0;
                                foreach ($categories as $categoryid=>$category) {
                                    $i += 1;
                                    $show = 1; 
                                    if ($category["docs"] == "hide") { $show = 0; }

                                    if ($show == 1) {
                                        echo '<input type="radio" class="btn-check" name="cmd_sort" id="cmd_sort_' . $categoryid . '" onclick="swap_cmd_page(\'' . $category["name"] . '\')" autocomplete="off"/>
                                        <label class="btn btn-darkblurple" for="cmd_sort_' . $categoryid . '">' . $category["name"] . '</label>
                                        ';
                                    }
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container modulepage" modulepage="settings">
                <div class="row">
                    <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                        <div class="card card-featured card-featured-info">
                            <div class="card-header">
                                Global Settings
                            </div>
                            <div class="card-content">
                                <div tabindex="-1" role="group">
                                    <h4 class="smalltitle">Ignored Channels</h4>
                                </div>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" id="data_ignorechannel">
                                                <option selected disabled>Select a Channel</option>
                                                <?php
                                                    foreach ($guild_info["text_channels"] as $channel) {
                                                        echo '<option value="' . $channel["id"] . '" style="color: #FFFFFF">#' . clean($channel["name"]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_ignorechannel")[0].reportValidity()) { return; }; update_data("ignores/channel/add", $("#data_ignorechannel")[0].value)'>Add</button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <ul class="list-group">
                                            <?php
                                                foreach ($guild_info["data"]["settings"]["ignores"]["channels"] as $channel) {
                                                    if (!isset($guild_info["text_channels"][$channel])) { continue; }
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">'
                                                    .        '#' . clean($guild_info["text_channels"][$channel]["name"])
                                                    .        '<a href="#" onclick="javascript:update_data(\'ignores/channel/remove\', \'' . $channel . '\')" data-mdb-toggle="tooltip" title="Remove">'
                                                    .           '<i class="fas fa-trash-alt" style="font-size: 18px; color: #ff8686;"></i>'
                                                    .        '</a>'
                                                    .    '</li>';
                                                }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                                <div tabindex="-1" role="group" style="padding-top: 30px">
                                    <h4 class="smalltitle">Ignored Roles</h4>
                                </div>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <div class="select-control">
                                            <select class="form-control" id="data_ignorerole" onchange='this.style.color = document.getElementById("ignorerole-"+this.value).style.color'>
                                                <option selected disabled>Select a Role</option>
                                                <?php
                                                    foreach (array_reverse($guild_info["roles"]) as $role) {
                                                        echo '<option value="' . $role["id"] . '" id="ignorerole-' . $role["id"] . '" style="color: ' . ($role["color"] == "#000000" ? "#b9bbbe" : $role["color"]) . '">@' . clean($role["name"]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#data_ignorerole")[0].reportValidity()) { return; }; update_data("ignores/role/add", $("#data_ignorerole")[0].value)'>Add</button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <ul class="list-group">
                                            <?php
                                                foreach ($guild_info["data"]["settings"]["ignores"]["roles"] as $role) {
                                                    if (!isset($guild_info["roles"][$role])) { continue; }
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center" style="color: ' . ($guild_info["roles"][$role]["color"] == "#000000" ? "#b9bbbe" : $guild_info["roles"][$role]["color"]) . '">'
                                                    .        '@' . clean($guild_info["roles"][$role]["name"])
                                                    .        '<a href="#" onclick="javascript:update_data(\'ignores/role/remove\', \'' . $role . '\')" data-mdb-toggle="tooltip" title="Remove">'
                                                    .           '<i class="fas fa-trash-alt" style="font-size: 18px; color: #ff8686;"></i>'
                                                    .        '</a>'
                                                    .    '</li>';
                                                }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                                <div tabindex="-1" role="group" style="padding-top: 30px">
                                    <h4 class="smalltitle">Ignored Users</h4>
                                </div>
                                <div class="row">
                                    <div class="col-xxl-10 col-md-9">
                                        <ul class="list-group">
                                            <?php
                                                if (count($guild_info["data"]["settings"]["ignores"]["users"]) <= 0) {
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">No users</li>';
                                                }
                                                foreach ($guild_info["data"]["settings"]["ignores"]["users"] as $member) {
                                                    if (!isset($guild_info["members"][$member])) { continue; }
                                                    echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">'
                                                    .        '@' . clean($guild_info["members"][$member]["name"]) . "#" . $guild_info["members"][$member]["discriminator"]
                                                    // .        '<i class="fas fa-trash-alt" style="font-size: 18px; color: #ff8686;"></i>'
                                                    .    '</li>';
                                                }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                        <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-1 row-cols-xxl-2 g-2 g-lg-3">
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["autorole"]["enabled"] ? "success" : "danger"); ?>" id="module-card-autorole">
                                    <div class="card-header">
                                        Auto Role Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-autorole" onclick="toggle_module('autorole')" <?php echo ($guild_info["data"]["modules"]["autorole"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Automatically add roles to members on join</div>
                                        <a href="/manage/<?php echo $_GET["g"]; ?>/roles" class="card-link"><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["giveaways"]["enabled"] ? "success" : "danger"); ?>" id="module-card-giveaways">
                                    <div class="card-header">
                                        Giveaways Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-giveaways" onclick="toggle_module('giveaways')" <?php echo ($guild_info["data"]["modules"]["giveaways"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Create custom giveaways in a channel</div>
                                        <a href="" class="card-link" data-mdb-toggle="tooltip" title="Coming Soon..."><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["moderation"]["enabled"] ? "success" : "danger"); ?>" id="module-card-moderation">
                                    <div class="card-header">
                                        Moderation Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-moderation" onclick="toggle_module('moderation')" <?php echo ($guild_info["data"]["modules"]["moderation"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Moderation commands including a rules system</div>
                                        <a href="/manage/<?php echo $_GET["g"]; ?>/moderation" class="card-link"><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["sticky_roles"]["enabled"] ? "success" : "danger"); ?>" id="module-card-sticky_roles">
                                    <div class="card-header">
                                        Sticky Roles Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-sticky_roles" onclick="toggle_module('sticky_roles')" <?php echo ($guild_info["data"]["modules"]["sticky_roles"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Set roles to be reapplied when a user rejoins</div>
                                        <a href="/manage/<?php echo $_GET["g"]; ?>/roles" class="card-link"><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["welcomer"]["enabled"] ? "success" : "danger"); ?>" id="module-card-welcomer">
                                    <div class="card-header">
                                        Welcomer Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-welcomer" onclick="toggle_module('welcomer')" <?php echo ($guild_info["data"]["modules"]["welcomer"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Set roles to be re-applied when a user leaves and re-joins the server</div>
                                        <a href="" class="card-link" data-mdb-toggle="tooltip" title="Coming Soon..."><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($guild_info["data"]["modules"]["unflipper"]["enabled"] ? "success" : "danger"); ?>" id="module-card-unflipper">
                                    <div class="card-header">
                                        Unflipper Module
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="module-switch-unflipper" onclick="toggle_module('unflipper')" <?php echo ($guild_info["data"]["modules"]["unflipper"]["enabled"] ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Automatically unflips flipped tables<br><br></div>
                                        <span class="card-link">┬─┬ ノ( ゜-゜ノ)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $ct = 0; foreach ($categories as $category) { $ct += 1; ?>
                <div class="container modulepage" modulepage="<?php echo $category["name"]; ?>" style="display: none">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-2 g-lg-3">
                        <?php $c = 0; foreach ($category["cmds"] as $cmd) { $c += 1; 
                            $permission_level = $cmd["help"]["PERM"]["primary"];
                            $is_enabled = true;
                            if (isset($guild_info["data"]["settings"]["commands"][$cmd["name"]])) {
                                $is_enabled = $guild_info["data"]["settings"]["commands"][$cmd["name"]]["enabled"];
                                if ($guild_info["data"]["settings"]["commands"][$cmd["name"]]["perm"] != "default") {
                                    $permission_level = $guild_info["data"]["settings"]["commands"][$cmd["name"]]["perm"];
                                }
                            }
                            ?>
                            <div class="col">
                                <div class="card card-featured card-featured-<?php echo ($is_enabled ? "success" : "danger"); ?>" id="cmd-card-<?php echo $cmd["name"]; ?>">
                                    <div class="card-header">
                                        -<?php echo $cmd["name"]; ?>
                                        <div class="form-check form-switch" style="float: right">
                                            <input class="form-check-input switch-control" type="checkbox" id="cmd-switch-<?php echo $cmd["name"]; ?>" onclick="toggle_cmd('<?php echo $cmd['name']; ?>')" <?php echo ($is_enabled ? "checked" : ""); ?>>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px"><?php echo $cmd["help"]["DSRT"]; ?></div>
                                        <a href="#" class="card-link" data-mdb-toggle="modal" data-mdb-target="#cmdedit-modal-<?php echo $ct . "-" . $c; ?>"><i class="fas fa-cog"></i> Settings</a>
                                        <a href="#" class="card-link" data-mdb-toggle="modal" data-mdb-target="#cmd-modal-<?php echo $ct . "-" . $c; ?>"><i class="fas fa-question-circle"></i> Info</a>
                                    </div>
                                    <div class="modal fade" id="cmdedit-modal-<?php echo $ct . "-" . $c; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content" style="background: transparent;">
                                                <div class="card" style="margin-bottom: 40px; background-color: #2d3237;">
                                                    <div class="card-content" style="background-color: #343A40;">
                                                        <h1 class="cmd-title" style="text-align: left"><code>-<?php echo $cmd["name"]; ?></code></h1>
                                                    </div>
                                                    <div class="card-content card-description">
                                                        <div tabindex="-1" role="group">
                                                            <h4 class="smalltitle">Minimum Permission Level</h4>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xxl-10 col-md-9">
                                                                <div class="select-control">
                                                                    <select class="form-control" id="cmdpermlevel-<?php echo $ct . "-" . $c; ?>">
                                                                        <option value="0" <?php if ($permission_level == 0) { echo "selected"; } ?>>Everyone <?php if ($cmd["help"]["PSTR"]["name"] == "Everyone") { echo "(Default)"; } ?></option>
                                                                        <option value="5" <?php if ($permission_level == 5) { echo "selected"; } ?>>Server Moderator <?php if ($cmd["help"]["PSTR"]["name"] == "Server Moderator") { echo "(Default)"; } ?></option>
                                                                        <option value="4" <?php if ($permission_level == 4) { echo "selected"; } ?>>Server Administrator <?php if ($cmd["help"]["PSTR"]["name"] == "Server Administrator") { echo "(Default)"; } ?></option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#cmdpermlevel-<?php echo $ct . "-" . $c; ?>")[0].reportValidity()) { return; }; update_perm_data("<?php echo $ct . "-" . $c; ?>", "<?php echo $cmd["name"]; ?>", $("#cmdpermlevel-<?php echo $ct . "-" . $c; ?>")[0].value)' id="cmdpermsubmit-<?php echo $ct . "-" . $c; ?>">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="cmd-modal-<?php echo $ct . "-" . $c; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content" style="background: transparent;">
                                                <div class="card" style="margin-bottom: 40px; background-color: #2d3237;">
                                                    <div class="card-content" style="background-color: #343A40;">
                                                        <h1 class="cmd-title" style="text-align: left"><code>-<?php echo $cmd["name"]; ?></code></h1>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-xl-6" style="padding-right: 0">
                                                            <div class="card-content card-description cmd-desc">
                                                                <?php echo $cmd["help"]["DDOC"]; ?>
                                                            </div>
                                                            <div class="card-content card-description cmd-desc">
                                                                <p><strong>Bot Permissions:</strong></p>
                                                                <p>
                                                                    <?php
                                                                    foreach ($cmd["help"]["PERM"]["bot"] as $perm) {
                                                                        echo "<span class='badge mr-2' style='background-color: " . $perm[1][1] . "' data-mdb-toggle='tooltip' data-mdb-placement='bottom' title='" . $perm[1][2] . "'>" . $perm[0] ."</span>";
                                                                    }
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-xl-6">
                                                            <div class="card-content card-description cmd-desc">
                                                                <p><strong>Usage:</strong></p>
                                                                <p><?php echo $cmd["help"]["SYNT"]; ?></p>
                                                            </div>
                                                            <?php if ($cmd["help"]["ALAS"] != []) { ?>
                                                                <div class="card-content card-description cmd-desc">
                                                                    <p><strong>Aliases:</strong></p>
                                                                    <p>
                                                                        <?php
                                                                        foreach ($cmd["help"]["ALAS"] as $alias) {
                                                                            echo "<span class='badge mr-2' style='background-color: #706db4'>" . $alias ."</span>";
                                                                        }
                                                                        ?>
                                                                    </p>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($ct == 1) { ?>
                            <div class="col">
                                <div class="card card-featured card-featured-primary" id="cmd-cardcustom">
                                    <div class="card-header">
                                        Custom
                                    </div>
                                    <div class="card-content">
                                        <div class="card-text" style="margin-bottom: 10px">Configure a command that is not listed here</div>
                                        <a href="#" class="card-link" data-mdb-toggle="modal" data-mdb-target="#cmdedit-modalcustom"><i class="fas fa-cog"></i> Settings</a>
                                    </div>
                                    <div class="modal fade" id="cmdedit-modalcustom" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content" style="background: transparent;">
                                                <div class="card" style="margin-bottom: 40px; background-color: #2d3237;">
                                                    <div class="card-content" style="background-color: #343A40;">
                                                        <h1 class="cmd-title" style="text-align: left"><code>Custom</code></h1>
                                                    </div>
                                                    <div class="card-content card-description">
                                                        <div tabindex="-1" role="group">
                                                            <h4 class="smalltitle">Command name</h4>
                                                        </div>
                                                        <div class="row" style="padding-bottom: 22px">
                                                            <div class="col-xxl-10 col-md-9">
                                                                <input id="cmdpermnamecustom" type="text" class="form-control" placeholder="help" maxlength="32" required="">
                                                            </div>
                                                        </div>
                                                        <div tabindex="-1" role="group">
                                                            <h4 class="smalltitle">Minimum Permission Level</h4>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xxl-10 col-md-9">
                                                                <div class="select-control">
                                                                    <select class="form-control" id="cmdpermlevelcustom">
                                                                        <option value="0" selected>Everyone</option>
                                                                        <option value="5">Server Moderator</option>
                                                                        <option value="4">Server Administrator</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button class="btn btn-md btn-blurple m-0 px-3" onclick='if (!$("#cmdpermlevelcustom")[0].reportValidity()) { return; }; update_perm_data("custom", $("#cmdpermnamecustom")[0].value, $("#cmdpermlevelcustom")[0].value)' id="cmdpermsubmit-custom">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="cmd-modal-<?php echo $ct . "-" . $c; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content" style="background: transparent;">
                                                <div class="card" style="margin-bottom: 40px; background-color: #2d3237;">
                                                    <div class="card-content" style="background-color: #343A40;">
                                                        <h1 class="cmd-title" style="text-align: left"><code>-<?php echo $cmd["name"]; ?></code></h1>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-xl-6" style="padding-right: 0">
                                                            <div class="card-content card-description cmd-desc">
                                                                <?php echo $cmd["help"]["DDOC"]; ?>
                                                            </div>
                                                            <div class="card-content card-description cmd-desc">
                                                                <p><strong>Bot Permissions:</strong></p>
                                                                <p>
                                                                    <?php
                                                                    foreach ($cmd["help"]["PERM"]["bot"] as $perm) {
                                                                        echo "<span class='badge mr-2' style='background-color: " . $perm[1][1] . "' data-mdb-toggle='tooltip' data-mdb-placement='bottom' title='" . $perm[1][2] . "'>" . $perm[0] ."</span>";
                                                                    }
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-xl-6">
                                                            <div class="card-content card-description cmd-desc">
                                                                <p><strong>Usage:</strong></p>
                                                                <p><?php echo $cmd["help"]["SYNT"]; ?></p>
                                                            </div>
                                                            <?php if ($cmd["help"]["ALAS"] != []) { ?>
                                                                <div class="card-content card-description cmd-desc">
                                                                    <p><strong>Aliases:</strong></p>
                                                                    <p>
                                                                        <?php
                                                                        foreach ($cmd["help"]["ALAS"] as $alias) {
                                                                            echo "<span class='badge mr-2' style='background-color: #706db4'>" . $alias ."</span>";
                                                                        }
                                                                        ?>
                                                                    </p>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
    	</div>
    </div>
</div>

<script>

function update_data(update, value, reload=true) {
    $("#loady")[0].style.display = "";
    $("#contentbox")[0].style.display = "none";    
    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:update, value:value},
        success: function(response) {
            console.log(response);
            if (reload) {
                changePage("commands");
            }
        }
    });
}

function update_perm_data(commanditem, commandname, value) {
    $("#cmdpermsubmit-" + commanditem)[0].style.setProperty("background-color", "#16181A", "important");
    $("#cmdpermsubmit-" + commanditem)[0].style.setProperty("color", "#16181A", "important");
    $("#cmdpermsubmit-" + commanditem).addClass("spinner");

    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"command/permission", command:commandname, value:value},
        success: function(response) {
            console.log(response);
            $("#cmdpermsubmit-" + commanditem)[0].style.backgroundColor = "";
            $("#cmdpermsubmit-" + commanditem)[0].style.color = "";
            $("#cmdpermsubmit-" + commanditem).removeClass("spinner");
        }
    });
}

</script>
