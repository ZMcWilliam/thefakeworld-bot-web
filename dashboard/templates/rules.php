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
?>


<div class="container mx-auto" style="padding-top: 30px; max-width: 95%">
    <div class="row mx-auto" style="width: 100%;">
    	<div class="doc mx-auto" style="width: 100%">
    		<div class="row">
                <div class="col-12 col-xl-6 doc-option" style="padding-bottom: 30px">
                    <div class="card card-featured card-featured-info">
                        <div class="card-header">
                            Rule Creator
                        </div>
                        <div class="card-content">
                            <div tabindex="-1" role="group">
                                <h4 class="smalltitle">Add Rule</h4>
                                <p>Add a new rule to the list of rules.</p>
                                <div class="row" style="margin-bottom: 20px">
                                    <div class="col-xxxl-2 col-12"><span>Rule Code</span></div>
                                    <div class="col-xxxl-10 col-12">
                                        <input required id="data_rulecode" type="text" class="form-control" placeholder="Enter Unique Code (4 letters)" minlength="4" maxlength="4" pattern="[a-zA-Z]+" title="The rule code must be 4 letters">
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 20px">
                                    <div class="col-xxxl-2 col-12"><span>Title</span></div>
                                    <div class="col-xxxl-10 col-12">
                                        <input required id="data_ruletitle" type="text" class="form-control" placeholder="Enter Title" maxlength="40">
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 20px">
                                    <div class="col-xxxl-2 col-12"><span>Description</span></div>
                                    <div class="col-xxxl-10 col-12">
                                        <div class="form-outline textarea-control">
                                            <textarea required id="data_ruledesc" class="form-control" placeholder="Enter Description" rows="2" maxlength="1024"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 20px">
                                    <div class="col-xxxl-2 col-12"><span>Color</span></div>
                                    <div class="col-xxxl-10 col-12">
                                        <input required id="data_rulecol" type="color" class="form-control" value="#22aa66" style="padding: 0px">
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 40px">
                                    <div class="col-xxxl-2 col-12"><span>Punishments</span></div>
                                    <script>
                                        offences = [];

                                        function get_formatted_time(seconds) {
                                            timevalues = [ ['weeks', 604800], ['days', 86400], ['hours', 3600], ['minutes', 60], ['seconds', 1] ];
                                            result = [];
                                            for (var i = 0; i < timevalues.length; i++) {
                                                name = timevalues[i][0];
                                                count = timevalues[i][1];
                                                value = Math.floor(seconds/count);
                                                if (value) {
                                                    seconds -= value * count;
                                                    if (value == 1) {
                                                        name = name.slice(0, -1);
                                                    }
                                                    result.push(value.toString() + " " + name);
                                                }
                                            }
                                            return result.join(", ")
                                        }
                                        function add_punishment() {
                                            if (offences.length >= 8) {
                                                var notify = $.notify('<strong>Error:</strong> You can only have up to 8 punishments', {
                                                  type: 'danger',
                                                  allow_dismiss: true,
                                                });
                                                return;
                                            }
                                            var type = document.getElementById("add_rule_form").punish_type.value;
                                            var duration = ($.inArray(type, ["mute", "ban"]) >= 0) ? document.getElementById("add_rule_form").punish_duration.value : 0;
                                            if (duration === "") {
                                                var notify = $.notify('<strong>Error:</strong> You must include a duration (minutes). For a permanent time use 0', {
                                                  type: 'danger',
                                                  allow_dismiss: true,
                                                });
                                                return;
                                            }
                                            
                                            var offence_linkings = {"warn" : ["Warn", "52b1ff"], "kick" : ["Kick", "8c52ff"], "mute" : ["Mute", "ffff52"], "ban" : ["Ban", "ff5252"]}
                                            var offence_color = offence_linkings[type][1];
                                            var offence_name = offence_linkings[type][0] + (duration != 0 ? " (" + get_formatted_time(duration*60) + ")" : "");
                                            var offence_number = offences.length + 1;
                                            
                                            punishment_offence_group.innerHTML += '<li id="punishment_offence_1" style="border-left: 3px solid #' + offence_color + '" class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center"><span>' + offence_name + '</span><div><small class="text-muted">Offence ' + offence_number + '</small></div></li>';
                                            offences.push([type, duration*60]);
                                        }
                                    </script>
                                    <div class="col-xxxl-10 col-12">
                                        <ul class="list-group" id="punishment_offence_group">
                                            <li style="margin-bottom: 15px" class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">
                                                <form id="add_rule_form">
                                                    <div class="row" style="width: 100%">
                                                        <div class="col-12" style="padding-bottom: 15px">
                                                            <input type="radio" class="btn-check" name="punish_type" id="punish_type_warn" autocomplete="off" value="warn" checked/>
                                                            <label class="btn btn-darkblurple btn-sm" for="punish_type_warn" style="margin: 0; padding-left: 8px; padding-right: 8px;">Warn</label>

                                                            <input type="radio" class="btn-check" name="punish_type" id="punish_type_kick" autocomplete="off" value="kick"/>
                                                            <label class="btn btn-darkblurple btn-sm" for="punish_type_kick" style="margin: 0; padding-left: 8px; padding-right: 8px;">Kick</label>

                                                            <input type="radio" class="btn-check" name="punish_type" id="punish_type_mute" autocomplete="off" value="mute"/>
                                                            <label class="btn btn-darkblurple btn-sm" for="punish_type_mute" style="margin: 0; padding-left: 8px; padding-right: 8px;">Mute</label>

                                                            <input type="radio" class="btn-check" name="punish_type" id="punish_type_ban" autocomplete="off" value="ban"/>
                                                            <label class="btn btn-darkblurple btn-sm" for="punish_type_ban" style="margin: 0; padding-left: 8px; padding-right: 8px;">Ban</label>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="row" style="width: 100%">
                                                                <div class="col-xxl-8 col-8" data-mdb-toggle="tooltip" data-mdb-placement="bottom" title="Only required for mute/ban"><input required name="punish_duration" type="number" class="form-control btn-sm" placeholder="Duration (min)" style="height: 29px" min=0></div>
                                                                <div class="col-xxl-4 col-4"><button class="btn btn-md btn-blurple m-0 px-3 btn-sm" type="button" onclick="add_punishment()">Add</button></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button class="btn btn-md btn-blurple m-0 px-3" onclick="add_rule()">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6 doc-option" style="padding-bottom: 30px">
                    <?php

                    $current_rules = $guild_info["data"]["modules"]["moderation"]["rules"]["rules"];
                    foreach ($current_rules as $rule) { ?>
                        <div class="card card-featured card-featured-primary" style="border-color: #<?php echo $rule["color"]; ?>; margin-bottom: 30px">
                            <div class="card-header">
                                Rule Code: <strong><?php echo clean($rule["code"]); ?></strong>
                                <a href="#" onclick="javascript:update_data('rules/remove', '<?php echo clean($rule['code']); ?>')" data-mdb-toggle="tooltip" title="Delete Rule" style="float: right"><i class="fas fa-trash-alt" style="font-size: 18px; color: #cccccc"></i></a>
                            </div>
                            <div class="card-content">
                                <div tabindex="-1" role="group">
                                    <h4 class="smalltitle"><?php echo clean($rule["name"]); ?></h4>
                                    <p><?php echo $rule["DDESC"]; ?></p>
                                    <div class="row">
                                        <div class="col-12">
                                            <ul class="list-group">
                                                <?php
                                                $n = 1;
                                                foreach ($rule["punishments"] as $offence) {
                                                    $offence_linkings = array("warn"=>["Warn", "52b1ff"], "kick"=>["Kick", "8c52ff"], "mute"=>["Mute", "ffff52"], "ban"=>["Ban", "ff5252"]);
                                                    echo '<li style="border-left: 3px solid #' . $offence_linkings[$offence[0]][1] . '" class="list-group-item list-group-item-darker d-flex justify-content-between align-items-center">';
                                                        echo '<span>' . $offence_linkings[$offence[0]][0] . ($offence[2] == "" ? "" : " (" . $offence[2] . ")") . '</span>';
                                                        echo '<small class="text-muted">Offence ' . $n . '</small>';
                                                    echo '</li>';
                                                    $n += 1;
                                                }
                                                ?>
                                            </ul>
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
            changePage("rules");
        }
    });
}

function add_rule() {
    if (!$("#data_rulecode")[0].reportValidity()) { return; }
    if (!$("#data_ruletitle")[0].reportValidity()) { return; }
    if (!$("#data_ruledesc")[0].reportValidity()) { return; }
    if (!$("#data_rulecol")[0].reportValidity()) { return; }
    $("#loady")[0].style.display = "";
    $("#contentbox")[0].style.display = "none";    
    $.ajax({
        url : window.location.href,
        type: "POST",
        data : {update:"rules/add", code:$("#data_rulecode")[0].value, title:$("#data_ruletitle")[0].value, description:$("#data_ruledesc")[0].value, color:$("#data_rulecol")[0].value, offences:offences},
        success: function(response) {
            console.log(response);
            changePage("rules");
        }
    });
}

</script>
<?php
}
?>