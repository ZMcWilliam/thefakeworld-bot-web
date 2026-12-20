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

<div class="container mx-auto" style="padding-top: 30px; max-width: 95%; display: none;" id="loaded">
    <div class="row align-items-center mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 mx-auto doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-danger">
                        <div class="card-header">
                            Rules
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


$all_users = array();
$action_users = array();
$action_authors = array();

$current_actions = $guild_info["data"]["modules"]["moderation"]["actions"];
foreach ($current_actions as $case=>$action) {
    if (isset($action["user"])) {
        if (isset($guild_info["members"][$action["user"]])) {
            $all_users[$action["user"]] = array($guild_info["members"][$action["user"]]["name"], $guild_info["members"][$action["user"]]["discriminator"]);
            $action_users[$action["user"]] = array($guild_info["members"][$action["user"]]["name"], $guild_info["members"][$action["user"]]["discriminator"]);
        } else {
            $userinfo = json_decode(bot_get_d_user_info($action["user"]), true);
            $all_users[$action["user"]] = array($userinfo["name"], $userinfo["disc"]);
            $action_users[$action["user"]] = array($userinfo["name"], $userinfo["disc"]);
        }
    }
    if (isset($action["author"])) {
        if (isset($guild_info["members"][$action["author"]])) {
            $all_users[$action["author"]] = array($guild_info["members"][$action["author"]]["name"], $guild_info["members"][$action["author"]]["discriminator"]);
            $action_authors[$action["author"]] = array($guild_info["members"][$action["author"]]["name"], $guild_info["members"][$action["author"]]["discriminator"]);
        } else {
            $userinfo = json_decode(bot_get_d_user_info($action["author"]), true);
            $all_users[$action["author"]] = array($userinfo["name"], $userinfo["disc"]);
            $action_authors[$action["author"]] = array($userinfo["name"], $userinfo["disc"]);
        }
    }
}

?>


<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <script>
                            function filter_history() {
                                filterform = document.getElementById("history_filter_form");
                                historyitems = document.getElementsByClassName("historyitem");
                                if (filterform.history_filter.value == "all") {
                                    document.getElementById("filter_section_user").style.display="none";
                                    document.getElementById("filter_section_author").style.display="none";
                                    document.getElementById("filter_section_type").style.display="none";
                                    for (i=0; i < historyitems.length; i++) {
                                        historyitems[i].style.display = "";
                                    }
                                }
                                else if (filterform.history_filter.value == "user") {
                                    document.getElementById("filter_section_user").style.display="";
                                    document.getElementById("filter_section_author").style.display="none";
                                    document.getElementById("filter_section_type").style.display="none";
                                    for (i=0; i < historyitems.length; i++) {
                                        if (historyitems[i].getAttribute("a_user") == filterform.filter_user[1].value) {
                                            historyitems[i].style.display = "";
                                        } else {
                                            historyitems[i].style.display = "none";
                                        }
                                    }
                                }
                                else if (filterform.history_filter.value == "author") {
                                    document.getElementById("filter_section_user").style.display="none";
                                    document.getElementById("filter_section_author").style.display="";
                                    document.getElementById("filter_section_type").style.display="none";
                                    for (i=0; i < historyitems.length; i++) {
                                        if (historyitems[i].getAttribute("a_author") == filterform.filter_author[1].value) {
                                            historyitems[i].style.display = "";
                                        } else {
                                            historyitems[i].style.display = "none";
                                        }
                                    }
                                }
                                else if (filterform.history_filter.value == "type") {
                                    document.getElementById("filter_section_user").style.display="none";
                                    document.getElementById("filter_section_author").style.display="none";
                                    document.getElementById("filter_section_type").style.display="";
                                    for (i=0; i < historyitems.length; i++) {
                                        if (historyitems[i].getAttribute("a_type") == filterform.filter_stype.value) {
                                            historyitems[i].style.display = "";
                                        } else {
                                            historyitems[i].style.display = "none";
                                        }
                                    }
                                }
                            }
                        </script>
                        <form id="history_filter_form">
                            <div class="card-header">
                                Moderation
                            </div>
                            <div class="card-content">
                                <div tabindex="-1" role="group">
                                    <h4 class="smalltitle">Filter</h4>
                                    <p>Select a filter for the moderation history.</p>
                                    <div class="row">
                                        <div class="col-12">
                                            <div>
                                                <input type="radio" class="btn-check" name="history_filter" id="filter_all" value="all" onclick="filter_history()" autocomplete="off" checked/>
                                                <label class="btn btn-darkblurple" for="filter_all">All</label>

                                                <input type="radio" class="btn-check" name="history_filter" id="filter_user" value="user" onclick="filter_history()" autocomplete="off"/>
                                                <label class="btn btn-darkblurple" for="filter_user">User</label>

                                                <input type="radio" class="btn-check" name="history_filter" id="filter_author" value="author" onclick="filter_history()" autocomplete="off"/>
                                                <label class="btn btn-darkblurple" for="filter_author">Author</label>

                                                <input type="radio" class="btn-check" name="history_filter" id="filter_type" value="type" onclick="filter_history()" autocomplete="off"/>
                                                <label class="btn btn-darkblurple" for="filter_type">Type</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div tabindex="-1" role="group" style="padding-top: 30px; display: none" id="filter_section_user">
                                    <div tabindex="-1" role="group">
                                        <h4 class="smalltitle">User</h4>
                                        <p>Select the user you would like to filter to.</p>
                                        <div class="select-control">
                                            <select class="form-control" name="filter_user" onchange="filter_history()">
                                                <?php
                                                    foreach ($action_users as $userid=>$user) {
                                                        echo '<option value="' . $userid . '">@' . clean($user[0]) . "#" . clean($user[1]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div tabindex="-1" role="group" style="padding-top: 30px; display: none" id="filter_section_author">
                                    <div tabindex="-1" role="group">
                                        <h4 class="smalltitle">Author</h4>
                                        <p>Select the author you would like to filter to.</p>
                                        <div class="select-control">
                                            <select class="form-control" name="filter_author" onchange="filter_history()">
                                                <?php
                                                    foreach ($action_authors as $userid=>$user) {
                                                        echo '<option value="' . $userid . '">@' . clean($user[0]) . "#" . clean($user[1]) . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div tabindex="-1" role="group" style="padding-top: 30px; display: none" id="filter_section_type">
                                    <div tabindex="-1" role="group">
                                        <h4 class="smalltitle">Type</h4>
                                        <p>Select the type of cast you would like to filter to.</p>
                                        <div class="row">
                                            <div class="col-12">
                                                <div>
                                                    <input type="radio" class="btn-check" name="filter_stype" id="filter_warn" value="warn" onclick="filter_history()" autocomplete="off" checked/>
                                                    <label class="btn btn-darkblurple" for="filter_warn">Warn</label>

                                                    <input type="radio" class="btn-check" name="filter_stype" id="filter_kick" value="kick" onclick="filter_history()" autocomplete="off"/>
                                                    <label class="btn btn-darkblurple" for="filter_kick">Kick</label>

                                                    <input type="radio" class="btn-check" name="filter_stype" id="filter_mute" value="mute" onclick="filter_history()" autocomplete="off"/>
                                                    <label class="btn btn-darkblurple" for="filter_mute">Mute</label>

                                                    <input type="radio" class="btn-check" name="filter_stype" id="filter_ban" value="ban" onclick="filter_history()" autocomplete="off"/>
                                                    <label class="btn btn-darkblurple" for="filter_ban">Ban</label>

                                                    <input type="radio" class="btn-check" name="filter_stype" id="filter_revoke" value="revoke" onclick="filter_history()" autocomplete="off"/>
                                                    <label class="btn btn-darkblurple" for="filter_revoke">Revoke</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-xl-6 doc-option" style="padding-bottom: 30px">
                    <?php
                    $current_actions = $guild_info["data"]["modules"]["moderation"]["actions"];
                    $offence_linkings = array("warn"=>["Warn", "52b1ff"], "kick"=>["Kick", "8c52ff"], "mute"=>["Mute", "ffff52"], "ban"=>["Ban", "ff5252"], "revoke"=>["Revoke", "52ff6c"]);
                    
                    ksort($current_actions);

                    foreach ($current_actions as $case=>$action) { 
                            ?>
                            <div class="card card-featured card-featured-primary historyitem" a_user="<?php if (isset($action["user"])) { echo $action["user"]; } ?>" a_author="<?php if (isset($action["author"])) { echo $action["author"]; } ?>" a_type="<?php echo $action["type"]; ?>" style="border-left: 3px solid #<?php echo $offence_linkings[$action["type"]][1]; ?>; border-top: 0px solid; margin-bottom: 30px; <?php if (isset($action["revoked"])) { echo ($action["revoked"] ? "border-right: 3px solid #ff8686;" : ""); } ?>">
                                <div class="card-header">
                                    Case: <strong><?php echo $case; ?></strong>
                                </div>
                                <div class="card-content">
                                    <div tabindex="-1" role="group">
                                        <h4 class="smalltitle"><?php echo $offence_linkings[$action["type"]][0]; ?> <?php if (isset($action["revoked"])) { if ($action["revoked"]) { echo "<code><strong>REVOKED</strong></code>"; } } ?></h4>
                                        <p><?php echo $action["reason"]; ?></p>
                                        <div class="row">
                                            <div class="col-12">
                                                <?php 
                                                    if (in_array($action["type"], array("mute", "ban"))) {
                                                        echo '<ul class="list-group" style="margin-bottom: 10px">';
                                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">';
                                                                echo '<span><strong>Duration: </strong>' . ($action["duration"] == 0 ? "Permanent" : $action["duration_words"]) . '</span>';
                                                            echo '</li>';
                                                        echo '</ul>';
                                                    } 
                                                    else if ($action["type"] == "revoke") {
                                                        echo '<ul class="list-group" style="margin-bottom: 10px">';
                                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">';
                                                                echo '<span><strong>Original Case: </strong>' . $action["case"] . '</span>';
                                                            echo '</li>';
                                                        echo '</ul>';
                                                    }
                                                    echo '<ul class="list-group">';
                                                        if (isset($action["user"])) {
                                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">';
                                                                echo '<span><strong>User: </strong>' . clean($all_users[$action["user"]][0]) . "#" . clean($all_users[$action["user"]][1]) . '</span>';
                                                            echo '</li>';
                                                        }
                                                        if (isset($action["author"])) {
                                                            echo '<li class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">';
                                                                echo '<span><strong>Author: </strong>' . clean($all_users[$action["author"]][0]) . "#" . clean($all_users[$action["author"]][1]) . '</span>';
                                                            echo '</li>';
                                                        }
                                                    echo '</ul>';
                                                ?>
                                            </div>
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
</div>

<?php
}
?>