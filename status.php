<?php

include $_SERVER['DOCUMENT_ROOT'] . '/templates/functions.php';
$nav_text = "TheFakeWorld Bot";
$nav_tab = "index";
$head_title = "TheFakeWorld Bot";
$meta_title = "TheFakeWorld Bot";
$head_description = "TheFakeWorld Bot is a highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";
$meta_description = "A highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system";

?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:700|Roboto&display=swap">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/mdb.min.css">
    <style>
        body {
            font-family: whitney,Helvetica Neue,Helvetica,Arial,sans-serif;
            color: #FEFEFE;
            background-color: #7789C5;
        }
        .title {
            font-weight: 700;
            font-size: 55px;
            color: #FFFFFF;
            font-family: poppins;
        }
        .subtitle {
            font-size: 22px;
        }
        .subtitle span {
            font-weight: 600;
            color: #FFFFFF;
        }
        .navbar.navbar-dark .breadcrumb .nav-item.active>.nav-link, .navbar.navbar-dark .navbar-nav .nav-item.active>.nav-link {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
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
        .image-feature {
            display: -webkit-box;
            display: -webkit-flex;
            display: -ms-flexbox;
            display: flex;
            -webkit-flex-direction: row;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-align-items: center;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            max-width: 1200px;
            margin: 2em auto;
        }
        .image-feature-image {
            -webkit-order: 1;
            -ms-flex-order: 1;
            order: 1;
            -webkit-flex: 1;
            -ms-flex: 1;
            flex: 1;
            border: 1px solid #86acff;
            max-height: 350px;
            object-fit: cover;
            transition: 0.1s linear;
        }
        .image-feature-image:hover {
            border: 1px solid #22aa66;
        }
        .image-feature--right .image-feature-image {
            -webkit-order: 2;
            -ms-flex-order: 2;
            order: 2;
        }
        .image-feature-content {
            margin: 0em 1.5em;
            -webkit-order: 2;
            -ms-flex-order: 2;
            order: 2;
            -webkit-flex: 1;
            -ms-flex: 1;
            flex: 1;
            color: #a8a8a8;
        }
        .image-feature-title {
            text-transform: uppercase;
            margin-top: 0;
            color: #86acff
        }
        .image-feature--right .image-feature-content {
            -webkit-order: 1;
            -ms-flex-order: 1;
            order: 1;
        }
        h3 {
            display: block;
            font-size: 1.17em;
            margin-block-start: 1em;
            margin-block-end: 1em;
        }
        a {
            color: #bdbdbd;
        }
        .final_invite {
            text-align: center;
            padding: 2em 0;
        }
        @media screen and (max-width: 1350px) {
            .logo {
                display: none!important;
            }
        }
        @media (min-width: 576px) {
            .container {
                max-width: 540px;
            }
        }
        @media (min-width: 768px) {
            .container {
                max-width: 720px;
            }
        }
        @media (min-width: 992px) {
            .container {
                max-width: 960px;
            }
        }
        @media (max-width: 750px) {
            .invitebtn {
                display: none !important;
            }
        }
        @media (min-width: 1000px) {
            .image-feature-image {
                display: block !important;
            }
            .image-feature-imagemobile {
                display: none !important;
            }
        }
        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }
        @media (max-width: 999px) {
            .image-feature-image {
                display: none !important;
            }
            .image-feature-imagemobile {
                display: block !important;
            }
        }
        @media (max-width: 800px) {
            .title {
                font-size: 40px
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
        .featureimg {
            display: block;
            max-width: 90%;
            height: auto;
        }
        .featureimgcarousel {
            display: block;
            max-width: 100%;
            height: auto;
        }

        .jumbotron.vertical-center {
          margin-bottom: 0;
        }

        .vertical-center {
          min-height: 100%;
          min-height: 100vh;
          display: -webkit-box;
          display: -moz-box;
          display: -ms-flexbox;
          display: -webkit-flex;
          display: flex; 
            -webkit-box-align : center;
          -webkit-align-items : center;
               -moz-box-align : center;
               -ms-flex-align : center;
                  align-items : center;
          width: 100%;
                 -webkit-box-pack : center;
                    -moz-box-pack : center;
                    -ms-flex-pack : center;
          -webkit-justify-content : center;
                  justify-content : center;
        }
    </style>
</head>

<body>
    <div class="vertical-center" style="height: 100vh">
    	<div class="container">
    		<div class="container header" style="padding-top: 15px">
    			<div class="row justify-content-center">
    				<div class="row align-items-center">
    					<div class="col text-center">
                            <div class="headerbreaktop"></div>
    						<h1 class="title">TheFakeWorld</h1>
                            <?php
                                $bot_data = json_decode(get_bot_data(), true);
                                echo "<p class='subtitle'>Serving <span id='data_members'>" . $bot_data["members"] . "</span> members in <span id='data_guilds'>" . $bot_data["guilds"] . "</span> servers</p>";
                                echo '<div class="progress mx-auto" style="width: 500px">
                                    <div class="progress-bar" role="progressbar" id="data_progress" style="width: ' . $bot_data["progress"] . '%; background-color: #86acff"></div>
                                </div>';
                            ?>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </div>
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
        if(typeof(EventSource) !== "undefined") {
            var source = new EventSource("data_source.php");
            var last = "";
            source.onmessage = function(event) {
                if((event.data != last)) {
                    var json = JSON.parse(event.data);
                    document.getElementById("data_members").innerText = json["members"];
                    document.getElementById("data_guilds").innerText = json["guilds"];
                    document.getElementById("data_progress").style.width = json["progress"];
                }
                last = event.data;
            };
        }
    </script>
</body>
</html>
