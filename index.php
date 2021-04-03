<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";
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
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/head.php"); ?>
    <style>
        body {
            font-family: whitney,Helvetica Neue,Helvetica,Arial,sans-serif;
            color: #FEFEFE;
            background-color: #2C2F33;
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
        .background {
            background-image: url(/img/Banner-Small.png);
            min-height: 100vh!important;
            background-origin: padding-box;
            background-position: 0 0;
            background-repeat: no-repeat;
            background-size: contain!important;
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
            .headerbreak {
                display: none;
            }
        }
        @media (min-width: 950px) {
            .background {
                background-image: url(/img/Banner-Medium.png);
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
        @media (min-width: 1100px) {
            .background {
                background-image: url(/img/Banner-Large.png);
            }
        }
        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }
        @media (min-width: 1530px) {
            .header {
                padding-top: 4% !important;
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
    </style>
</head>

<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/nav.php"); ?>
    <div class="background">
        <div class="container">
            <div class="container header" style="padding-top: 15px">
                <div class="row justify-content-center">
                    <div class="row align-items-center" style="width: 760px">
                        <div class="col logo" width="320px">
                            <img src="/img/logo.png" style="width: 320px">
                        </div>
                        <div class="col d-flex align-items-center justify-content-center">
                            <div>
                                <h1 class="title">TheFakeWorld</h1>
                                <div></div>
                                <?php
                                    $bot_data = json_decode(get_bot_data(), true);
                                    echo "<center><p class='subtitle'>Serving <span id='data_members'>" . $bot_data["members"] . "</span> members in <span id='data_guilds'>" . $bot_data["guilds"] . "</span> servers</p></center>"
                                ?>
                                <div class="row">
                                    <div class="col-6"><a href="/invite" class="btn btn-block rounded-pill invitebtn"><i class="fas fa-link"></i> Invite</a></div>
                                    <div class="col-6"><a href="/docs" class="btn btn-block rounded-pill invitebtn"><i class="fas fa-book"></i> Docs</a></div>
                                </div>
                                <div class="headerbreak" style="margin-top: 100px"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container" style="padding-top: 8%">
            <div style="max-width: 1200px; margin: 0 auto; text-align: center; padding: 1em">
            	<h3 style="color: #86acff; max-width: 1200px">WHY THEFAKEWORLD?</h3>
            	<p style="margin:0 auto;max-width:800px;color: #bdbdbd">TheFakeWorld Bot is a highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system. We are constantly updating the bot so keep a look out for new features!</p>
            </div>

            <div class="image-feature image-feature">
                <div id="carouselDashboard" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/dashboard.png" alt="Dashboard" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Dashboard</h3>
            		Easily configure the bot in your server with our dashboard!<br><br>Each command on the bot can be enabled or disabled based on your servers needs, this also includes changing the permission level for a command!
            	</div>
            </div>
            <center>
                <div id="carouselDashboardMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/dashboard.png" alt="Dashboard" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            </center>
            
            <div class="image-feature image-feature--right">
                <div id="carouselMusic" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/music-songs.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-queue.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-commands-1.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-commands-2.png" alt="Music" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselMusic" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Music</h3>
            		One of the best music bots on discord with many music-related commands to ensure the music experience is perfect!<br><br>A fair queue system where everyone gets to hear their song! No more waiting through a really long queue before your song gets played.<br><br>Play songs from <strong>YouTube</strong>, <strong>SoundCloud</strong>, <strong>Bandcamp</strong>, <strong>Newgrounds</strong>, <strong>Spotify</strong>, and <strong>Discord</strong>!
            	</div>
            </div>
            <center>
                <div id="carouselMusicMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/music-songs.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-queue.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-commands-1.png" alt="Music" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/music-commands-2.png" alt="Music" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselMusicMobile" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            </center>
            
            <div class="image-feature image-feature">
                <div id="carouselModeration" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/moderation-basic.png" alt="Moderation" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Moderation</h3>
            		Many moderation commands including a full moderation log to help keep your server fun and safe!<br><br>Includes a rules system where you can automate a punishment pathway based on a rule someone has broken
            	</div>
            </div>
            <center>
                <div id="carouselModerationMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/moderation-basic.png" alt="Moderation" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            </center>
            
            <div class="image-feature image-feature--right">
                <div id="carouselStickyRoles" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/stickyroles.png" alt="Sticky Roles" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Sticky Roles</h3>
            		Make roles sticky so that when a user rejoins with that role, TheFakeWorld will re-add it!<br><br>Useful for protecting against mute-bypassers.
            	</div>
            </div>
            <center>
                <div id="carouselStickyRolesMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/stickyroles.png" alt="Sticky Roles" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            </center>
            
            <div class="image-feature image-feature">
                <div id="carouselPrefixes" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/prefixes.png" alt="Custom Prefixes" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Customisable Prefixes</h3>
            		Set your own prefixes for your community to use! Have multiple bots using the same prefix? This will help!<br><br>Mentioning the bot will always work.
            	</div>
            </div>
            <center>
                <div id="carouselPrefixesMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/prefixes.png" alt="Custom Prefixes" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            </center>

            <div class="image-feature image-feature--right">
                <div id="carouselFun" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/pokemon.png" alt="Pokemon" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/fun-bread.png" alt="Bread" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselFun" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Fun</h3>
            		Multiple fun commands for your community to use such as the ability to send eachother bread, view pokemon, and more!
            	</div>
            </div>
            <center>
                <div id="carouselFunMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/pokemon.png" alt="Pokemon" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                        <img src="/img/feature/fun-bread.png" alt="Bread" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselFunMobile" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            </center>

            <div class="image-feature image-feature image-feature">
                <div id="carouselWelcomer" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item">
                    	<img src="/img/feature/welcomer-examples.png" alt="Welcomer Setup" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/welcomer-commands.png" alt="Welcomer Setup" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item active">
                    	<img src="/img/feature/welcomer-message.png" alt="Welcomer Example" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/autorole.png" alt="Autorole" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselWelcomer" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Welcomer and Autorole</h3>
            		Set up custom messages for when people join and leave your server, this includes parameters for even more configuration!<br><br>Tie this in with the autorole system to automatically assign people roles when they join your server!
            	</div>
            </div>
            <center>
                <div id="carouselWelcomerMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item">
                        <img src="/img/feature/welcomer-examples.png" alt="Welcomer Setup" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                        <img src="/img/feature/welcomer-commands.png" alt="Welcomer Setup" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item active">
                        <img src="/img/feature/welcomer-message.png" alt="Welcomer Example" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                        <img src="/img/feature/autorole.png" alt="Autorole" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselWelcomerMobile" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            </center>


            <div class="image-feature image-feature--right">
                <div id="carouselGiveaways" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/giveaway-example.png" alt="Giveaways" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/giveaway-message.png" alt="Giveaways" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselGiveaways" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Giveaways</h3>
            		Easily create giveaways for your server! Includes a very quick giveaway creator allowing for great customisation!
            	</div>
            </div>
            <center>
                <div id="carouselGiveawaysMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/giveaway-example.png" alt="Giveaways" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                        <img src="/img/feature/giveaway-message.png" alt="Giveaways" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselGiveawaysMobile" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            </center>

            <div class="image-feature image-feature image-feature">
                <div id="carouselProfiles" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/profiles.png" alt="Profiles" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/leaderboard.png" alt="Leaderboards" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselProfiles" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Profiles System</h3>
            		A custom profile system with badges! Try to get them all and show off a special gold profile!<br><br>Check your stats against others with the leaderboard!
            	</div>
            </div>
            <center>
                <div id="carouselProfilesMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/profiles.png" alt="Profiles" class="featureimgcarousel">
                    </div>
                    <div class="carousel-item">
                    	<img src="/img/feature/leaderboard.png" alt="Leaderboards" class="featureimgcarousel">
                    </div>
                  </div>
                  <a class="carousel-control-next" href="#carouselProfilesMobile" role="button" data-mdb-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
            </center>

            <div class="image-feature image-feature--right">
                <div id="carouselPolls" class="carousel slide carousel-fade featureimg image-feature-image" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                    	<img src="/img/feature/polls.png" alt="Polls" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            	<div class="image-feature-content">
            		<h3 class="image-feature-title">Poll System</h3>
            		Quickly and easily create polls with up to 10 answers! Can also create a strawpoll for you (up to 30 answers)!
            	</div>
            </div>
            <center>
                <div id="carouselPollsMobile" class="carousel slide carousel-fade featureimg image-feature-image image-feature-imagemobile" data-mdb-ride="carousel">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/img/feature/polls.png" alt="Polls" class="featureimgcarousel">
                    </div>
                  </div>
                </div>
            </center>

            <div class="final_invite">
                <h3>And many many more!</h3>
                <div style="display:inline-block">
                    <a href="/invite" target="_blank" class="btn btn-block rounded-pill"><i class="fas fa-link"></i> Invite</a>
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
        if(typeof(EventSource) !== "undefined") {
            var source = new EventSource("data_source.php");
            var last = "";
            source.onmessage = function(event) {
                if((event.data != last)) {
                    var json = JSON.parse(event.data);
                    document.getElementById("data_members").innerText = json["members"];
                    document.getElementById("data_guilds").innerText = json["guilds"];
                }
                last = event.data;
            };
        }
    </script>
</body>
</html>
