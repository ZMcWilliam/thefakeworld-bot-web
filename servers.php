<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

$nav_text = "TheFakeWorld Bot • Servers";
$nav_tab = "dashboard";
$head_title = "TheFakeWorld Bot • Servers";
$meta_title = "TheFakeWorld Bot";
$head_description = "TheFakeWorld Bot is a highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";
$meta_description = "A highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";

if (!isset($_SESSION["access_token"])) { 
    redirect("/login"); 
    die();
}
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
        .title {
            font-weight: 700;
            font-size: 55px;
            color: #FFFFFF;
            font-family: poppins;
        }
        .subtitle {
            font-size: 20px;
        }
        .subtitle span {
            font-weight: 600;
            color: #FFFFFF;
        }
        .navbar.navbar-dark .breadcrumb .nav-item.active>.nav-link, .navbar.navbar-dark .navbar-nav .nav-item.active>.nav-link {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .background {
            min-height: 100vh!important;
            padding: 5px;
            padding-top: 0px;
            background-position: 0 0;
            background-repeat: no-repeat;
            background-size: cover;
            overflow: hidden;
            position: relative;
        }
        .background .backgroundImage {
            transform: translateX(-50%);
            left: 50%;
            position: absolute;
            min-width: 100%;
            display: block;
            vertical-align: top;
            z-index: -1;
        }
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto; max-width: 1540px;
        }
        .rounded-pill {
            border: 3px solid #EFEFEF;
            color: #EFEFEF;
            font-size: 16px;
            font-weight: 600;
            background-color: transparent;
            padding: .7rem 1.6rem;
        }
        .rounded-pill:hover {
            background-color: #eee!important;
            border-color: transparent!important;
            border-width: 3px!important;
            color: #2715a7
        }
        @media screen and (max-width: 1350px) {
            .logo {
                display: none!important;
            }
        }
        @media (max-width: 750px) {
            .invitebtn {
                display: none !important;
            }
            .headerbreak {
                display: none;
            }
        }
        @media (min-width: 1530px) {
            .header {
                padding-top: 4% !important;
            }
        }

        @media (max-width: 800px) {
            .title {
                font-size: 34px
            }
            .subtitle {
                font-size: 18px;
            }
        }
        @media (max-width: 370px) {
            .title {
                font-size: 30px;
                margin-bottom: 0px;
            }
            .subtitle {
                font-size: 13px;
            }
            .navbar-brand {
                margin-right: 0px;
                font-size: 1.1rem;
            }
        }
        strong {
            font-weight: 600;
        }
        code {
            color: #86acff;
            background-color: #353b40;
        }
        .doc .card {
            background-color: #343A40;
            width: 100%;
        }
        .doc .card-content {
            padding: 10px;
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
            color: #86acff;
        }
        .subscription {
            padding: 1em;
            clear: both;
            vertical-align: top;
        }
        .manage {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }
        .manage .server-tile-wrapper .server-tile {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            height: 150px;
            width: 150px;
            background-color: #4f545c;
            background-size: cover;
            background-position: 50%;
            background-repeat: no-repeat;
            margin-left: 15px;
            margin-right: 15px;
        }
        .manage .server-tile-wrapper .server-name {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #23272a;
            height: 40px;
            font-size: 14px;
            color: white;
            margin-bottom: 30px;
            width: 150px;
            margin-left: 15px;
            margin-right: 15px;
            text-align: center;
        }
        .manage .server-tile-wrapper .server-tile.inactive {
            filter: grayscale(100%);
        }
        .manage .server-tile-wrapper .server-name.inactive {
            background-color: #23272a;
        }
        .manage .server-tile-wrapper:hover .server-tile {
            filter: grayscale(0%);
        }
        .manage .server-tile-wrapper:hover .server-name {
            background-color: #86ACFF;
        }
    </style>
</head>

<body onload="document.getElementById('loady').style.display = 'none'; document.getElementById('loaded').style.display = ''">
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/nav.php"); ?>
    <div class="background">
        <img class="backgroundImage" src="/img/Banner-Compact.png" />
    	<div class="container">
    		<div class="container header" style="padding-top: 15px">
    			<div class="row justify-content-center">
    				<div class="row align-items-center">
    					<div class="col text-center">
    						<h1 class="title">Dashboard</h1>
    						<p style="color: #FFF;" class="subtitle">Please select a server to get started<br></p>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
        <div class="container mx-auto" style="padding-top: 6%;" id="loady">
            <div class="dot-flashing"></div>
        </div>
    	<div class="container mx-auto" style="padding-top: 6%; display: none" id="loaded">
    		<div class="container header mx-auto" style="padding-top: 15px; width: 100%">
    			<div class="row align-items-center mx-auto" style="width: 100%;">
    				<div class="container doc mx-auto">
    					<div class="row">
                            <div class="col-12 d-flex mx-auto align-items-stretch doc-option" style="padding: 0">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="subscription manage">

                                        <?php
                                            $servers = discord_get_guilds();
                                            $bot_servers = json_decode(get_bot_guilds());

                                            function sorter($a, $b) {
                                                return strcmp(strtolower($a["id"]), strtolower($b["id"]));
                                            }
                                            usort($servers, "sorter");

                                            foreach ($servers as $server) {
                                                if ($server["permissions"] & 0x20) { 
                                                    if (property_exists($bot_servers, $server["id"])) {?>
                                                        <div class="server-tile-wrapper">
                                                            <a href="/manage/<?php echo $server["id"]; ?>" class="server-tile" style="background-image: url(&quot;https://cdn.discordapp.com/icons/<?php echo $server["id"]; ?>/<?php echo $server["icon"]; ?>.png?size=256&quot;);"></a>
                                                            <div class="server-name"><?php echo $server["name"]; ?></div>
                                                        </div>
                                                    <?php
                                                    }
                                                }
                                            }
                                            foreach ($servers as $server) {
                                                if ($server["permissions"] & 0x20) { 
                                                    if (!property_exists($bot_servers, $server["id"])) {?>
                                                        <div class="server-tile-wrapper">
                                                            <a href="/manage/<?php echo $server["id"]; ?>" class="server-tile inactive" style="background-image: url(&quot;https://cdn.discordapp.com/icons/<?php echo $server["id"]; ?>/<?php echo $server["icon"]; ?>.png?size=256&quot;);"></a>
                                                            <div class="server-name inactive"><?php echo $server["name"]; ?></div>
                                                        </div>
                                                    <?php
                                                    }
                                                }
                                            }
                                        ?>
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
    <br><br>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/footer.php"); ?>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script type="text/javascript" src="/js/jquery.min.js"></script>
    <script type="text/javascript" src="/js/popper.min.js"></script>
    <script type="text/javascript" src="/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/js/mdb.min.js"></script>
    <script type="text/javascript"></script>
    <script>
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    })
    </script>
</body>
</html>
