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
    if (strval($svrc["id"]) == $_GET["g"]) {
        if ($svrc["permissions"] & 0x20) { 
            $valid = true; break; 
        }
    }
}
if (!$valid and ($_SESSION["user_id"] != 280618116566745088)) {
    redirect("https://discord.com/oauth2/authorize?&client_id=398344371201769473&scope=bot+applications.commands&permissions=473296081&guild_id=" . urlencode($_GET["g"]) . "&response_type=code&redirect_uri=https://bot.thefakeworld.net/login.php");
    die();
}

if (isset($_POST["update"])) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    $badrequest = '{"success" : false, "message" : "Bad Request", "stage" : "A"}';
    $valid_types = array("nickname", "add_prefix", "remove_prefix", "control_roles", "moderation/logging_channel", "moderation/rules_channel", "moderation/mute_role", "moderation/format", "rules/add", "rules/remove", "roles/add_sticky", "roles/rem_sticky", "roles/set_auto", "slowmode/add", "slowmode/remove", "ignores/channel/add", "ignores/channel/remove", "ignores/role/add", "ignores/role/remove", "module/toggle", "command/toggle", "command/permission");
    
    $update = $_POST["update"];
    if (in_array($update, $valid_types)) {
        if ($update == "control_roles") {
            $mod_role = intval($_POST["mod_role"]);
            $admin_role = intval($_POST["admin_role"]);
            if (!$mod_role) { echo $badrequest; die(); }
            if (!$admin_role) { echo $badrequest; die(); }

            $res = bot_post("/api/guilds/" . $_GET["g"] . "/control_roles", json_encode(array("mod_role"=>$mod_role, "admin_role"=>$admin_role, "user"=>$_SESSION["user_id"])));
        }
        else if ($update == "rules/add") {
            $code = $_POST["code"];
            $title = $_POST["title"];
            $description = $_POST["description"];
            $color = str_replace("#", "", $_POST["color"]);
            $offences = $_POST["offences"];
            if (strlen($code) != 4) { echo $badrequest; die(); }
            if (strlen($title) > 40) { echo $badrequest; die(); }
            if (strlen($description) > 1024) { echo $badrequest; die(); }
            if (!(ctype_xdigit($color)) && !(strlen($color)==6)) { echo $badrequest; die(); }
            foreach ($offences as $offence) {
                if (!in_array($offence[0], array("warn", "mute", "kick", "ban"))) { echo $badrequest; die(); }
                if (!is_numeric($offence[1])) { echo $badrequest; die(); }
            }

            $res = bot_post("/api/guilds/" . $_GET["g"] . "/rules/add", json_encode(array("code"=>$code, "title"=>$title, "description"=>$description, "color"=>$color, "offences"=>$offences, "user"=>$_SESSION["user_id"])));
        }
        else if ($update == "slowmode/add") {
            $channel = $_POST["channel"];
            $interval = $_POST["interval"];
            $duration = $_POST["duration"];
            if (!intval($channel)) { echo $badrequest; die(); }
            if (!intval($interval)) { echo $badrequest; die(); }
            if (intval($duration) < 0) { echo $badrequest; die(); }

            $res = bot_post("/api/guilds/" . $_GET["g"] . "/slowmode/add", json_encode(array("channel"=>$channel, "interval"=>$interval, "duration"=>$duration, "user"=>$_SESSION["user_id"])));
        }
        else {
            $value = $_POST["value"];
            if ($update == "nickname" && strlen($value) > 32) { echo $badrequest; die(); }
            if ($update == "add_prefix" && strlen($value) > 5) { echo $badrequest; die(); }
            if ($update == "remove_prefix" && strlen($value) > 5) { echo $badrequest; die(); }
            if ($update == "moderation/logging_channel" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "moderation/rules_channel" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "moderation/mute_role" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "moderation/format" && !in_array($value, array("default", "compact", "compact_nocode"))) { echo $badrequest; die(); }
            if ($update == "rules/remove" && strlen($value) != 4) { echo $badrequest; die(); }
            if ($update == "roles/add_sticky" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "roles/rem_sticky" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "roles/set_auto" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "slowmode/remove" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "ignores/channel/add" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "ignores/channel/remove" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "ignores/role/add" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "ignores/role/remove" && !intval($value)) { echo $badrequest; die(); }
            if ($update == "module/toggle" && !isset($_POST["module"])) { echo $badrequest; die(); }
            if ($update == "command/toggle" && !isset($_POST["command"])) { echo $badrequest; die(); }
            if ($update == "command/permission" && !isset($_POST["command"])) { echo $badrequest; die(); }
            
            if ($update == "module/toggle") { $update = "module/" . rawurlencode($_POST["module"]) . "/toggle"; }
            if ($update == "command/toggle") { $update = "command/" . rawurlencode($_POST["command"]) . "/toggle"; }
            if ($update == "command/permission") { $update = "command/" . rawurlencode($_POST["command"]) . "/permission"; }

            $res = bot_post("/api/guilds/" . $_GET["g"] . "/" . $update, json_encode(array("value"=>$value, "user"=>$_SESSION["user_id"])));
        }
    }
    if (!isset($res)) {
        echo '{"code" : 404, "message" : "Not Found", "stage" : "A"}';
    } else {
        if ($res[1]["http_code"] == 200) { echo '{"code" : 200, "message" : "OK", "stage" : "B"}'; } 
        else { echo '{"code" : ' . $res[1]["http_code"] . ', "message" : "' . _statustext($res[1]["http_code"]) . ', "stage" : "B"}'; }
    }
    die();
}

$guild_info_str = bot_get_guild($_GET["g"]);
$guild_info = json_decode($guild_info_str, true);
$_SESSION["guild_info"] = $guild_info;

if (isset($guild_info["error"]) and ($_SESSION["user_id"] != 280618116566745088)) {
    redirect("https://discord.com/oauth2/authorize?&client_id=398344371201769473&scope=bot&permissions=103935041&guild_id=" . $_GET["g"] . "&response_type=code&redirect_uri=https://bot.thefakeworld.net/login.php");
    die();
} else if (isset($guild_info["error"]) and $_SESSION["user_id"] == 280618116566745088) {
    echo "WARNING: Guild Info Error";
}

$category = "home";
$valid_categories = array("home"=>"Home", "botsettings"=>"Core • Bot Settings", "commands"=>"Core • Commands", "logs"=>"Core • Dashboard Logs", "moderation"=>"Moderation • General", "rules"=>"Moderation • Rules", "history"=>"Moderation • History", "roles"=>"Tools • Roles", "slowmode"=>"Tools • Slowmode");
if (isset($_GET["p"])) {
    if (array_key_exists($_GET["p"], $valid_categories)) { 
        $category = $_GET["p"]; 
    }
}
$pagename = $valid_categories[$category];
 
$nav_text = "TheFakeWorld Bot • Manage Server";
$nav_tab = "dashboard";
$head_title = "TheFakeWorld Bot • Manage Server";
$meta_title = "TheFakeWorld Bot";
$head_description = "TheFakeWorld Bot is a highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";
$meta_description = "A highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";

?>

<!DOCTYPE html>
<html>
<head>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/head.php"); ?>

    <style>
        body {
            font-family: whitney,Helvetica Neue,Helvetica,Arial,sans-serif;
            background-color: #2C2F33;
            scroll-behavior: smooth;
        }
        .navbar.navbar-dark .breadcrumb .nav-item.active>.nav-link, .navbar.navbar-dark .navbar-nav .nav-item.active>.nav-link {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .content {
            min-height: 100vh!important;
            padding-top: 0px;
            background-position: 0 0;
            background-repeat: no-repeat;
            background-size: cover;
            overflow: hidden;
            position: relative;
        }
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto; max-width: 1540px;
        }
        strong {
            font-weight: 600;
        }
        code {
            color: #86acff;
            background-color: #353b40;
        }
        .doc .card {
            color: #fefefe;
            font-size: .875rem;
            background-color: #343A40;
            width: 100%;
        }
        .doc .card-content {
            padding: 20px;
        }

        .smalltitle, .tinytitle {
            color: #fefefe;
            font-weight: 700;
        }
        .smalltitle {
            font-size: 22px;
        }
        .selecttitle {
            font-size: 14px;
            color: #BBBBBB;
        }
        .card-content p {
            color: #DDDDDD;
        }
        .card-content span {
            color: #DDDDDD;
        }
        
        .textarea-control {
            color: #e4e7ea;
            background-color: #515b65;
            background-clip: padding-box;
            border: 0px solid #23282c;
            border-radius: .25rem;
        }
        .textarea-control .form-notch {
            display: none !important;
        }

        .textarea-control textarea:focus {
            color: #e4e7ea;
            background-color: #515b65;
            background-clip: padding-box;
            border: 2px solid #86ACFF;
            border-radius: .25rem;
        }

        .form-control {
            color: #e4e7ea;
            background-color: #515b65;
            background-clip: padding-box;
            border: 0px solid #23282c;
            border-radius: .25rem;
        }

        .form-control::placeholder {
            color: #ACB4BC;
        }

        .form-control:focus {
            color: #e4e7ea;
            background-color: #515b65;
            background-clip: padding-box;
            border: 2px solid #86ACFF;
            border-radius: .25rem;
        }

        .form-control:disabled {
            background-color: #3e454d;
        }

        .switch-control:checked {
            border-color: #212428;
        }

        .switch-control[type=checkbox]:checked {
            background-color: #212428;
        }

        .form-switch .switch-control:checked[type=checkbox]:after {
            background-color: #67F2C1;
        }
        .form-switch .switch-control:not(:checked)[type=checkbox]:after {
            background-color: #aeaeae;
        }

        .switch-control[type=checkbox]:checked:focus {
            background-color: #212428;
        }

        .list-group-item-darker {
            color: #DDDDDD;
            background-color: #414a52;
        }

        .table-xs th, .table-xs td {
            padding: 0.3rem;
        }
        .dashlogs td {
            color: #AAA;
        }
        @media (max-width: 768px) {
            .dashlogs .time {
                display: none
            }
        }

.select-control {
  position: relative;
}

.select-control:after {
    content: '\f107';
    font-family: "Font Awesome 5 Free";
    font-size: 17px;
    background-color: #515b65;
    font-weight: 900;
    color: #e4e7ea;
    right: 11px;
    top: 3px;
    height: 32px;
    padding: 3px 0px 0px 10px;
    border-left: 1px solid #e4e7ea;
    position: absolute;
    pointer-events: none;
}

.select-control select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
}

.btn-blurple {
    color: #fff;
    background-color: #7289DA !important;
}

.card-featured {
	border-top: 3px solid #33353F;
}

.card-featured .card-header {
	border-radius: 0;
}

.card-featured-top {
	border-top: 3px solid #CCC;
}

.card-featured-right {
	border-right: 3px solid #CCC;
}

.card-featured-bottom {
	border-bottom: 3px solid #CCC;
}

.card-featured-left {
	border-left: 3px solid #CCC;
}

.card-featured-primary {
	border-color: #CCC;
}

.card-featured-primary .card-header {
	color: #CCC;
}

.card-featured-success {
	border-color: #22aa66;
}

.card-featured-success .card-header {
	color: #22aa66;
}

.card-featured-warning {
	border-color: #ed9c28;
}

.card-featured-warning .card-header {
	color: #ed9c28;
}

.card-featured-danger {
	border-color: #f45942;
}

.card-featured-danger .card-header {
	color: #f45942;
}

.card-featured-info {
	border-color: #86ACFF;
}

.card-featured-info .card-header {
	color: #86ACFF;
}

.card-featured-dark {
	border-color: #171717;
}

.card-featured-dark .card-header {
	color: #171717;
}

.homeinfo-col {
    margin-top: 0; 
    padding-top: 10px; 
    padding-bottom: 10px;
    color: #EEE;
}

.homeinfo-col strong {
    color: #888;
}

    </style>
    <style>
        #loady {
            font-weight: bold;
            color: #FFF !important;
        }
        
        #loady div {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .dot-flashing {
            position: relative;
            width: 20px;
            height: 20px;
            border-radius: 10px;
            background-color: #7289da;
            color: #7289da;
            animation: dot-flashing 1s infinite linear alternate;
            animation-delay: .5s;
        }
        
        .dot-flashing::before, .dot-flashing::after {
            content: '';
            display: inline-block;
            position: absolute;
            top: 0;
        }
        
        .dot-flashing::before {
            left: -30px;
            width: 20px;
            height: 20px;
            border-radius: 10px;
            background-color: #7289da;
            color: #7289da;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 0s;
        }
        
        .dot-flashing::after {
            left: 30px;
            width: 20px;
            height: 20px;
            border-radius: 10px;
            background-color: #7289da;
            color: #7289da;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 1s;
        }
        
        @keyframes dot-flashing {
            0% {
                background-color: #7289da;
            }
            50%,
            100% {
                background-color: #ebe6ff;
            }
        }
        a {
            color: #abb4be;
        }

.content {
    width: 100%;
}

.wrapper {
    display: flex;
    align-items: stretch;
}

#headerbar {
    background: #171717;
    color: #abb4be;
}

#headerbar.navbar.navbar-dark .breadcrumb .nav-item .nav-link, #headerbar.navbar.navbar-dark .navbar-nav .nav-item .nav-link {
    color: #abb4be !important;
}

#sidebar {
    min-width: 250px;
    max-width: 250px;
    background: #1e2124;
    color: #fff;
    transition: all 0.3s;
}

#sidebar .sidebar-header {
    padding: 20px;
    background: #1e2124;
}

#sidebar .sidebar-header strong {
    display: none;
    font-size: 1.8em;
}

#sidebar ul li a {
    padding: 10px;
    font-size: 1.1em;
    display: block;
}
#sidebar ul li a:hover {
    color: #FFF;
    background: #272A2E;
}
#sidebar ul li a i {
    margin-right: 10px;
}

#sidebar ul li.active > a {
    color: #fff;
    background: #272A2E;
    box-shadow: 2px 0 0 #86ACFF inset;
}

#sidebar ul.collapse li.active > a {
    color: #86ACFF;
    background: inherit;
    box-shadow: 0 0 0 0;
}
#sidebar ul.collapse li.active:hover > a {
    background: #272A2E;
}

#sidebar a[data-toggle="collapse"] {
    position: relative;
}

#sidebar a[aria-expanded="false"]::before, #sidebar a[aria-expanded="true"]::before {
    content: '\f107';
    display: block;
    position: absolute;
    right: 20px;
    font-family: "Font Awesome 5 Free";
    font-size: 1em;
    font-weight: 900;
}

#sidebar a[aria-expanded="true"]::before {
    content: '\f106';
}

#sidebar ul ul a {
    font-size: 0.9em !important;
    padding-left: 30px !important;
}

@media (max-width: 768px) {
    #sidebar {
        display: none;
    }
    #headerpage {
        display: none;
    }
}

@media (min-width: 768px) {
    #headerbar {
        display: none;
    }
}

#sidebar .sidebar-title {
    height: 50px;
    position: relative;
    padding: 15px;
    background: #171717;
}

#sidebar .sidebar-title-text {
    color: #465162;
    font-size: 0.8rem;
    display: block;
}

#sidebar .sidebar-toggle {
    color: #DDDDDD;
    font-size: 1.5rem;
    position: absolute;
    top: 9px;
    width: 73px;
    height: 50px;
    border-radius: 0 0 0 5px;
    text-align: center;
    cursor: pointer;
    right: 0;
}

#sidebar .sidebar-toggle:hover {
    color: #7289DA;
}

.page-header {
    background: #171717;
    color: #FFF;
    padding: 15px;
    line-height: 1.3rem;
    font-size: 1.2rem;
}

.btn-darkblurple {
    color: #FFF;
    border-color: #4E5D94;
    background-color: #4E5D94;
}

.btn-check:focus+.btn-darkblurple,.btn-darkblurple:focus,.btn-darkblurple:hover {
    color: #FFF;
    background-color: #4E5D94;
    border-color: #4E5D94
}

.btn-check:active+.btn-darkblurple,.btn-check:checked+.btn-darkblurple,.btn-darkblurple.active,.btn-darkblurple:active,.show>.btn-darkblurple.dropdown-toggle {
    color: #FFF;
    background-color: #7289DA;
    border-color: #86ACFF;
}

.btn-darkblurple.disabled,.btn-darkblurple:disabled {
    color: #FFF;
    border-color: #4E5D94;
}

@keyframes spinner {
  to {transform: rotate(360deg);}
}
 
.spinner:before {
  content: '';
  box-sizing: border-box;
  position: absolute;
  top: 50%;
  left: 50%;
  width: 20px;
  height: 20px;
  margin-top: -10px;
  margin-left: -10px;
  border-radius: 50%;
  border-top: 2px solid #07d;
  border-right: 2px solid transparent;
  animation: spinner .6s linear infinite;
}
    </style>

    <script>
        function changePage(page) {
            $(".sidebaritem").each(function(index) { $(this).removeClass("active"); })
            $(".sidebarsubitem").each(function(index) { $(this).parent().removeClass("active"); })
            $("#sidebaritem-" + page).parent().addClass("active");
            if ($("#sidebaritem-" + page).is("a")) {
                $("#sidebaritem-" + page).parent().parent().parent().addClass("active");
            }
            $("#sidebaritem-" + page).addClass("active");
            $("#loady")[0].style.display = "";
            $("#contentbox")[0].style.display = "none";
            $("#contentbox").load("/dashboard/templates/" + page + "?g=<?php echo $_GET["g"]; ?>&s", function() {
                $("#loady")[0].style.display = "none";
                $("#contentbox")[0].style.display = "";
                $('[data-mdb-toggle="tooltip"]').tooltip();
            });
            history.pushState({id: page}, '<?php echo $head_title; ?>', '/manage/<?php echo $_GET["g"]; ?>/' + page);

            var pagenames = {"home": "Home", "botsettings": "Core • Bot Settings", "commands": "Core • Commands", "logs": "Core • Dashboard Logs", "moderation": "Moderation • General", "rules": "Moderation • Rules", "history": "Moderation • History", "roles": "Tools • Roles", "slowmode": "Tools • Slowmode"}
            $("#headerpage").children()[0].innerText = pagenames[page];
        }
    </script>
</head>

<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/nav.php"); ?>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-title">
                <div class="sidebar-title-text">Navigation</div>
            </div>
            <div class="sidebar-header">
                <h3><?php echo clean($guild_info["name"]); ?></h3>
            </div>

            <ul class="list-unstyled components">
                <li id="sidebaritem-home" class="sidebaritem <?php echo($category == "home" ? "active" : ""); ?>">
                    <a href="/manage/<?php echo $_GET["g"]; ?>/home" onclick="changePage('home'); return false;">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                </li>
                <li class="sidebaritem <?php echo(in_array($category, array("botsettings", "commands", "logs")) ? "active" : ""); ?>">
                    <a><i class="fas fa-cog"></i>Core</a>
                    <ul class="collapse list-unstyled show" id="coreSubmenu">
                        <li class="<?php echo($category == "botsettings" ? "active" : ""); ?>">
                            <a id="sidebaritem-botsettings" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/botsettings" onclick="changePage('botsettings'); return false;"><i class="fas fa-robot"></i> Bot Settings</a>
                        </li>
                        <li class="<?php echo($category == "commands" ? "active" : ""); ?>">
                            <a id="sidebaritem-commands" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/commands" onclick="changePage('commands'); return false;"><i class="fas fa-terminal"></i> Commands</a>
                        </li>
                        <li class="<?php echo($category == "logs" ? "active" : ""); ?>">
                            <a id="sidebaritem-logs" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/logs" onclick="changePage('logs'); return false;"><i class="fas fa-list"></i> Dashboard Logs</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebaritem <?php echo(in_array($category, array("moderation", "rules", "history")) ? "active" : ""); ?>">
                    <a><i class="fas fa-gavel"></i>Moderation</a>
                    <ul class="collapse list-unstyled show" id="moderationSubmenu">
                        <li class="<?php echo($category == "moderation" ? "active" : ""); ?>">
                            <a id="sidebaritem-moderation" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/moderation" onclick="changePage('moderation'); return false;"><i class="fas fa-cogs"></i> General</a>
                        </li>
                        <li class="<?php echo($category == "rules" ? "active" : ""); ?>">
                            <a id="sidebaritem-rules" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/rules" onclick="changePage('rules'); return false;"><i class="fas fa-scroll"></i> Rules</a>
                        </li>
                        <li class="<?php echo($category == "history" ? "active" : ""); ?>">
                            <a id="sidebaritem-history" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/history" onclick="changePage('history'); return false;"><i class="fas fa-clock"></i> History</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebaritem <?php echo(in_array($category, array("roles", "welcomer", "giveaways", "slowmode")) ? "active" : ""); ?>">
                    <a><i class="fas fa-tools"></i>Tools</a>
                    <ul class="collapse list-unstyled show" id="toolsSubmenu">
                        <li class="<?php echo($category == "roles" ? "active" : ""); ?>">
                            <a id="sidebaritem-roles" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/roles" onclick="changePage('roles'); return false;"><i class="fas fa-magic"></i> Roles</a>
                        </li>
                        <li class="<?php echo($category == "slowmode" ? "active" : ""); ?>">
                            <a id="sidebaritem-slowmode" class="sidebarsubitem" href="/manage/<?php echo $_GET["g"]; ?>/slowmode" onclick="changePage('slowmode'); return false;"><i class="fas fa-stopwatch"></i> Slowmode</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div class="content">
            <header class="page-header" id="headerpage"><span><?php echo $pagename; ?></span></header>
            <nav id="headerbar" class="navbar navbar-expand-sm navbar-dark">
                <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#contentNav" aria-controls="contentNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
                </button>

                <div class="collapse navbar-collapse justify-content-start" id="contentNav">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/manage/<?php echo $_GET["g"]; ?>/home" onclick="changePage('home'); return false;">
                                <i class="fas fa-home"></i>
                                Home
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdownCore" data-mdb-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"></i>
                                Core
                            </a>
                            <div class="dropdown-menu dropdown-info" aria-labelledby="dropdownCore">
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/botsettings" onclick="changePage('botsettings'); return false;"><i class="fas fa-robot"></i> Bot Settings</a>
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/commands" onclick="changePage('commands'); return false;"><i class="fas fa-terminal"></i> Commands</a>
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/logs" onclick="changePage('logs'); return false;"><i class="fas fa-list"></i> Dashboard Logs</a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdownModeration" data-mdb-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-gavel"></i>
                                Moderation
                            </a>
                            <div class="dropdown-menu dropdown-info" aria-labelledby="dropdownModeration">
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/moderation" onclick="changePage('moderation'); return false;"><i class="fas fa-cogs"></i> General</a>
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/rules" onclick="changePage('rules'); return false;"><i class="fas fa-scroll"></i> Rules</a>
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/history" onclick="changePage('history'); return false;"><i class="fas fa-clock"></i> History</a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdownTools" data-mdb-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-tools"></i>
                                Tools
                            </a>
                            <div class="dropdown-menu dropdown-info" aria-labelledby="dropdownTools">
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/roles" onclick="changePage('roles'); return false;"><i class="fas fa-magic"></i> Roles</a>
                                <a class="dropdown-item" href="/manage/<?php echo $_GET["g"]; ?>/slowmode" onclick="changePage('slowmode'); return false;"><i class="fas fa-stopwatch"></i> Slowmode</a>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="navbar-nav ml-auto">
                    <span style="line-height: 1.3rem; font-size: 1.2rem; color: #FFFFFF"><?php echo $pagename; ?></span>
                </div>
            </nav>
            <div class="container mx-auto" id="loady">
                <div class="dot-flashing"></div>
                <?php //include($_SERVER['DOCUMENT_ROOT'] . "/dashboard/templates/" . $category . ".php"); ?>
            </div>
            <div id="contentbox" style="display: none; z-index: 1; background-color: #2c2f33"></div>
        </div>
    </div>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/footer.php"); ?>
    <script type="text/javascript" src="/js/jquery.min.js"></script>
    <script type="text/javascript" src="/js/popper.min.js"></script>
    <script type="text/javascript" src="/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/js/mdb.min.js"></script>
    <script type="text/javascript" src="/js/bootstrap-notify.min.js"></script>
    <script type="text/javascript"></script>
    <script>
    $(document).ready(function() {
      $("#sidebarCollapse").on("click", function() {
        $("#sidebar").toggleClass("active");
        $(this).toggleClass("active");
      });
    });
    $("#contentbox").load("/dashboard/templates/<?php echo $category; ?>?g=<?php echo $_GET["g"]; ?>", function() {
        $("#loady")[0].style.display = "none";
        $("#contentbox")[0].style.display = "";
        $('[data-mdb-toggle="tooltip"]').tooltip()
    });
</script>
</body>
</html>