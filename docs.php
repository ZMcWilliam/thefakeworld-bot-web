<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";
$nav_text = "TheFakeWorld Bot • Documentation";
$nav_tab = "docs";
$head_title = "TheFakeWorld Bot • Documentation";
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
        .cmd-use {
            color: #FFF;
            background-color: #353b40;
        }
        .doc .card {
            background-color: #343A40;
            width: 100%;
        }
        .doc .card-content {
            padding: 10px;
        }
        /* .doc .card .card-description {
            background-color: #2d3237;
        } */
        .sel-title {
            font-weight: 600;
            font-size: 20px;
            margin-top: 10px;
            text-align: center;
            color: #FFFFFF;
            font-family: poppins;
        }
        .doc-title {
            font-weight: 600;
            font-size: 30px;
            margin-top: 10px;
            text-align: center;
            color: #FFFFFF;
            font-family: poppins;
        }
        .cmd-title {
            font-weight: 600;
            font-size: 20px;
            margin-top: 10px;
            text-align: center;
            color: #FFFFFF;
            font-family: poppins;
        }
        .doc-img {
            display: inline;
            max-width: 20px;
            margin-right: 10px;
        }
        .doc-img-hover {
            display: none;
            max-width: 20px;
            margin-right: 10px;
        }

        .doc-option .btn {
            margin: 0;
            padding: 0;
            text-align: center;
            text-transform: inherit;
        }

        @media screen and (max-width: 1199px) {
            .doc-option .btn {
                margin-left: 10px !important;
                margin-right: 10px !important;
            }
        }
        @media (max-width: 992px) {
            .col-lg-6 {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
        }
        .doc-option .card-content {
            width: 100%;
        }
        .doc-option .active {
            background-color: #86acff;
        }

        .contents-title {
            font-size: 15px;
            margin-top: 10px;
            text-align: left;
            color: #86acff;
            font-family: poppins;
        }

        .cmd-desc {
            color: #DDD;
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
        .doc-contents:hover {
            background-color: #ffffff12;
        }
        .doc-contents {
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            align-items: center;
            display: flex;
            flex: 1 1 100%;
            letter-spacing: normal;
            min-height: 48px;
            outline: none;
            padding: 0 16px;
            position: relative;
            text-decoration: none;
            color: #DDD!important;
            border-radius: 4px;
            padding: 0 8px;
            margin-bottom: 8px;
            min-height: 40px;
            text-decoration: none;
        }
        .doc-contents.sub-active {
            background-color: #3387b4;
        }
        a {
            color: #86acff;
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
    						<h1 class="title">Documentation</h1>
    						<p style="color: #FFF;" class="subtitle">This is a full list of every command on TheFakeWorld Bot<br></p>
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
                            <?php
                                $db = get_bot_db();
                                $data = $db->query("SELECT data FROM bot_stats WHERE id = '3'")->fetch_assoc();
                                $categories = json_decode($data["data"], true);
                                $i = 0;
                                foreach ($categories as $category) {
                                    $i += 1;
                                    $show = 1; 
                                    if ($category["docs"] == "hide") { $show = 0; }
                                    // if ($category["lock"] == "keyword") { if ((isset($_GET["hlock"]) ? $_GET["hlock"] : "") != $category["lockmsg"]) { $show = 0; } } 
                                    
                                    if ($show == 1) {
                                        echo '<div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2 d-flex mx-auto align-items-stretch doc-option" style="padding: 0">';
                                        echo '<button type="button" class="card btn ' . ($i == 1 ? "active" : "") . '" style="margin-bottom: 40px;" onclick="changeDoc(\'' . $category["name"] . '\')" id="dselect-' . $category["name"] . '">';
                                            echo '<div class="card-content">';
                                                // echo "<img src='https://cdn.discordapp.com/emojis/" . $category["emoji"] . "?v=1' class='img-fluid doc-img' onerror='this.onerror=null; this.style.display=\"none\"'>";
                                                echo '<h1 class="sel-title">' . $category["name"] . '</h1>';
                                            echo '</div>';
                                        echo '</button>';
                                        echo '</div>';
                                    }
                                }
                            ?>
    					</div>
    				</div>
                    <?php
                        $i = 0;
                        foreach ($categories as $category) {
                            $i += 1;
                            $show = 1; 
                            if ($category["docs"] == "hide") { $show = 0; }
                            // if ($category["lock"] == "keyword") { if ((isset($_GET["hlock"]) ? $_GET["hlock"] : "") != $category["lockmsg"]) { $show = 0; } } 
                            
                            if ($show == 1) {
                                echo '<div class="container doc mx-auto" id="dsect-' . $category["name"] . '" style="' . ($i != 1 ? "display: none" : "") . '">';
    					            echo '<div class="row" style="padding-left: 15px">';
                                        echo '<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 mx-auto">';
                                            echo '<div class="row">';
                                                echo '<div class="card" style="margin-bottom: 40px;">';
                                                    echo '<div class="card-content mx-auto">';
                                                        echo "<img src='https://cdn.discordapp.com/emojis/" . $category["emoji"] . "?v=1' class='img-fluid mx-auto d-block' onerror='this.onerror=null; this.style.display=\"none\"'>";
                                                        echo '<h1 class="doc-title">' . $category["name"] . '</h1>';
                                                        echo '<p style="color: #DDD; text-align: center">' . $category["desc"] . '</p>';
                                                    echo '</div>';
                                                echo '</div>';
                                            echo '<div class="row">';
                                            echo '</div>';
                                                echo '<div class="card" style="margin-bottom: 40px;">';
                                                    echo '<div class="card-content">';
                                                        echo '<h1 class="cmd-title">Sub Commands</h1>';
                                                        echo '<div class="row">';
                                                            echo '<div class="col-12 col-xl-6"><a class="doc-contents sub-option-show sub-active" onclick="toggleSub(\'on\');"><i class="far fa-check-circle" style="font-size: 16px;"></i><div class="px-3">Show</div></a></div>';
                                                            echo '<div class="col-12 col-xl-6"><a class="doc-contents sub-option-hide" onclick="toggleSub(\'off\');"><i class="far fa-circle" style="font-size: 16px;"></i><div class="px-3">Hide</div></a></div>';
                                                        echo '</div>';
                                                    echo '</div>';
                                                echo '</div>';
                                                echo '<div class="card" style="margin-bottom: 40px;">';
                                                    echo '<div class="card-content">';
                                                        foreach ($category["cmds"] as $cmd) {
                                                            echo '<a class="doc-contents" onclick="document.getElementById(\'cmd-list-' . $category["name"] . '-' . $cmd["name"] . '\').scrollIntoView({behavior: \'smooth\'});"><i class="fas fa-chevron-right" style="font-size: 16px;"></i><div class="px-3">-' . $cmd["name"] . '</div></a>';
                                                        }
                                                    echo '</div>';
                                                echo '</div>';
                                            echo '</div>';
                                        echo '</div>';
                                        echo '<div class="col-sm-12 col-md-12 col-lg-6 col-xl-9 mx-auto" style="padding-left: 30px;">';
                                            foreach ($category["cmds"] as $cmd) {
                                                echo '<div class="card" style="margin-bottom: 40px; background-color: #2d3237;" id="cmd-list-' . $category["name"] . '-' . $cmd["name"] . '">';
                                                    echo '<div class="card-content" style="background-color: #343A40;">';
                                                        echo '<h1 class="cmd-title" style="text-align: left">-' . $cmd["name"];
                                                        echo "<img src='https://cdn.discordapp.com/emojis/" . $cmd["help"]["PSTR"]["emote"] . "?v=1' class='align-top' style='float: right; width: 25px' onerror='this.onerror=null; this.style.display=\"none\"' data-toggle='tooltip' data-placement='bottom' title='Access: " . $cmd["help"]["PSTR"]["name"] . "'></h1>";
                                                    echo '</div>';
                                                    echo '<div class="row">';
                                                        echo '<div class="col-12 col-xl-6" style="padding-right: 0">';
                                                            echo '<div class="card-content card-description cmd-desc">';
                                                                echo $cmd["help"]["DDOC"];
                                                            echo '</div>';
                                                            echo '<div class="card-content card-description cmd-desc">';
                                                                echo "<p><strong>Usage:</strong></p>";
                                                                echo "<p>" . $cmd["help"]["SYNT"] . "</p>";
                                                            echo '</div>';
                                                            echo '<div class="card-content card-description cmd-desc">';
                                                                echo "<p><strong>Bot Permissions:</strong></p>";
                                                                echo "<p>";
                                                                    foreach ($cmd["help"]["PERM"]["bot"] as $perm) {
                                                                        echo "<span class='badge mr-2' style='background-color: " . $perm[1][1] . "' data-toggle='tooltip' data-placement='bottom' title='" . $perm[1][2] . "'>" . $perm[0] ."</span>";
                                                                    }
                                                                echo "</p>";
                                                            echo '</div>';
                                                        echo '</div>';
                                                        echo '<div class="col-12 col-xl-6">';
                                                            if ($cmd["help"]["ALAS"] != []) {
                                                                echo '<div class="card-content card-description cmd-desc">';
                                                                    echo "<p><strong>Aliases:</strong></p>";
                                                                    echo "<p>";
                                                                        foreach ($cmd["help"]["ALAS"] as $alias) {
                                                                            echo "<span class='badge mr-2' style='background-color: #706db4'>" . $alias ."</span>";
                                                                        }
                                                                    echo "</p>";
                                                                echo '</div>';
                                                            }
                                                        echo '</div>';
                                                    echo '</div>';
                                                echo '</div>';
                                                if (isset($cmd["help"]["SUBC"])) {
                                                    foreach ($cmd["help"]["SUBC"] as $s_cmd) {
                                                        echo '<div class="card sub-card" style="margin-bottom: 40px; background-color: #2b323a;" id="cmd-list-' . $category["name"] . '-' . $s_cmd["name"] . '">';
                                                            echo '<div class="card-content" style="background-color: #333c47;">';
                                                                echo '<h1 class="cmd-title" style="text-align: left">-' . $s_cmd["name"];
                                                                echo "<div style='float: right'>";
                                                                    echo "<img src='https://cdn.discordapp.com/emojis/" . $s_cmd["help"]["PSTR"]["emote"] . "?v=1' class='align-top' style='float: right; width: 25px' onerror='this.onerror=null; this.style.display=\"none\"' data-toggle='tooltip' data-placement='bottom' title='Access: " . $s_cmd["help"]["PSTR"]["name"] . "'>";
                                                                    echo '<span class="badge mr-2" style="background-color: #3387b4" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="This command is a subcommand of -' . $cmd["name"] . '">Sub Command</span>';    
                                                                echo "</h1>";
                                                            echo '</div>';
                                                            echo '<div class="row">';
                                                                echo '<div class="col-12 col-xl-6" style="padding-right: 0">';
                                                                    echo '<div class="card-content card-description cmd-desc">';
                                                                        echo $s_cmd["help"]["DDOC"];
                                                                    echo '</div>';
                                                                    echo '<div class="card-content card-description cmd-desc">';
                                                                        echo "<p><strong>Usage:</strong></p>";
                                                                        echo "<p>" . $s_cmd["help"]["SYNT"] . "</p>";
                                                                    echo '</div>';
                                                                    echo '<div class="card-content card-description cmd-desc">';
                                                                        echo "<p><strong>Bot Permissions:</strong></p>";
                                                                        echo "<p>";
                                                                            foreach ($s_cmd["help"]["PERM"]["bot"] as $perm) {
                                                                                echo "<span class='badge mr-2' style='background-color: " . $perm[1][1] . "' data-toggle='tooltip' data-placement='bottom' title='" . $perm[1][2] . "'>" . $perm[0] ."</span>";
                                                                            }
                                                                        echo "</p>";
                                                                    echo '</div>';
                                                                echo '</div>';
                                                                echo '<div class="col-12 col-xl-6">';
                                                                    if ($s_cmd["help"]["ALAS"] != []) {
                                                                        echo '<div class="card-content card-description cmd-desc">';
                                                                            echo "<p><strong>Aliases:</strong></p>";
                                                                            echo "<p>";
                                                                                foreach ($s_cmd["help"]["ALAS"] as $alias) {
                                                                                    echo "<span class='badge mr-2' style='background-color: #706db4'>" . $alias ."</span>";
                                                                                }
                                                                            echo "</p>";
                                                                        echo '</div>';
                                                                    }
                                                                echo '</div>';
                                                            echo '</div>';
                                                        echo '</div>';
                                                    }
                                                }
                                            }
                                        echo '</div>';
                                    echo '</div>';
                                echo '</div>';
                            }
                        }
                    ?>
    			</div>
    		</div>
    	</div>
    </div>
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
    <script>
        var sections = <?php
            $i = 0;
            echo "[";
            foreach ($categories as $category) {
                $i += 1;
                $show = 1; 
                if ($category["lock"] == "keyword") { if ((isset($_GET["hlock"]) ? $_GET["hlock"] : "") != $category["lockmsg"]) { $show = 0; } } 
                if ($category["docs"] == "hide") { $show = 0; }
                
                if ($show == 1) {
                    
                    echo ($i == 1 ? "" : ", ") . '"' . $category["name"] . '"';
                }
            }
            echo "];";
        ?>

        function changeDoc(section) {
            for (i=0; i < sections.length; i++) {
                document.getElementById("dselect-" + sections[i]).classList.remove('active');
            }
            for (i=0; i < sections.length; i++) {
                document.getElementById("dsect-" + sections[i]).style.display = 'none';
            }
            document.getElementById("dselect-" + section).classList.toggle('active');
            document.getElementById("dsect-" + section).style.display = '';
        }

        function toggleSub(state) {
            selectors_show = document.getElementsByClassName("sub-option-show");
            selectors_hide = document.getElementsByClassName("sub-option-hide");
            sub_cards = document.getElementsByClassName("sub-card");
            for (i=0; i < selectors_show.length; i++) {
                if (state == "on") {
                    selectors_show[i].classList.add("sub-active");
                    selectors_show[i].getElementsByClassName("far")[0].classList.add("fa-check-circle");
                    selectors_show[i].getElementsByClassName("far")[0].classList.remove("fa-circle");
                } else {
                    selectors_show[i].classList.remove("sub-active");
                    selectors_show[i].getElementsByClassName("far")[0].classList.add("fa-circle");
                    selectors_show[i].getElementsByClassName("far")[0].classList.remove("fa-check-circle");
                }
            }
            for (i=0; i < selectors_hide.length; i++) {
                if (state == "off") {
                    selectors_hide[i].classList.add("sub-active");
                    selectors_hide[i].getElementsByClassName("far")[0].classList.add("fa-check-circle");
                    selectors_hide[i].getElementsByClassName("far")[0].classList.remove("fa-circle");
                } else {
                    selectors_hide[i].classList.remove("sub-active");
                    selectors_hide[i].getElementsByClassName("far")[0].classList.add("fa-circle");
                    selectors_hide[i].getElementsByClassName("far")[0].classList.remove("fa-check-circle");
                }
            }
            for (i=0; i < sub_cards.length; i++) {
                if (state == "off") {
                    sub_cards[i].style.display = "none";
                } else {
                    sub_cards[i].style.display = "";
                }
            }
        }
    </script>
</body>
</html>
