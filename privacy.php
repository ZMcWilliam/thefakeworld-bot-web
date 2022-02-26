<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

$nav_text = "TheFakeWorld Bot • Privacy Policy";
$nav_tab = "privacy";
$head_title = "TheFakeWorld Bot • Privacy Policy";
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
        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }
        @media (min-width: 1600px) {
            .container {
                max-width: 1540px;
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
        .plus-features .card {
            transition: linear 0.2s;
        }
        .plus-features .card:hover{
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,.12), 0 4px 8px rgba(0,0,0,.06);
        }
        .plus-features .card-title {
            margin-top: 0;
        }
        strong {
            font-weight: 600;
        }
        code {
            color: #86acff;
        }
    </style>
</head>

<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/nav.php"); ?>
    <div class="background">
        <img class="backgroundImage" src="/img/Banner-Compact.png" />
    	<div class="container">
    		<div class="container header" style="padding-top: 15px">
    			<div class="row justify-content-center">
    				<div class="row align-items-center">
    					<div class="col text-center">
    						<h1 class="title">Privacy Policy</h1>
    						<p style="color: #FFF;" class="subtitle">By using TheFakeWorld Bot, you agree to the following privacy policy.</p>
                            <div class="headerbreak" style="margin-top: 30px"></div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    	<div class="container mx-auto" style="padding-top: 6%;">
    		<div class="row justify-content-center">
                <div class="row" style="width: 100%; text-align: left; padding-bottom: 30px">
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    				    <h5 class="h3 text-right" style="color: #FFF; width: 100%; color: #86acff">Stored information</h5>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-9 d-flex align-items-stretch">
    				    <ul style="color: #DDD;">
                            <li><strong>Guild IDs</strong>: We use this to store configuration settings for modules which require data to be stored.</li>
                            <li><strong>User IDs</strong>: We use this to store configuration settings for users for features such as profile settings and command usage.</li>
                            <li><strong>Channel IDs</strong>: These are not logged by default and will only be logged when a user sets a channel for a bot feature (e.g Giveaways).</li>
                            <li><strong>Role IDs</strong>: These are not logged by default and will only be logged when a user sets a role for a bot feature (e.g ModRole, AdminRole, Sticky Roles).</li>
                            <li><strong>Message IDs</strong>: These are not logged by default and will only be logged when starboard is turned on, starboard requires this to function correctly.</li>
                            <li><strong>Command Usage</strong>: We log the number of times you use commands on the bot, this is for the displays on Profiles and the leaderboard</li>
                            <li><strong>Messages</strong>: We do <strong>not</strong> save message content, however message content is processed so features such as the starboard can function.</li>
                        </ul>
                    </div>
    			</div>
    			<div class="row" style="width: 100%; text-align: left; padding-bottom: 30px">
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    				    <h5 class="h3 text-right" style="color: #FFF; width: 100%; color: #86acff">Why/How data is stored</h5>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-9 d-flex align-items-stretch">
    				    <ul style="color: #DDD;">
                            <li>The information is stored in order to provide you with badges and allow the bot to function correctly, Most features require some form of data storage.</li>
                            <li>All data is only stored for as long as we need it, For example, giveaways data will only be stored whilst the giveaway is active</li>
                            <li>All data is stored in a secure database and is not accessible by anyone that does not have direct access to the bot's server</li>
                            <li>User-related data is automatically deleted after 6 months of a user not being in any servers with the bot</li>
                        </ul>
                    </div>
    			</div>
    			<div class="row" style="width: 100%; text-align: left; padding-bottom: 30px">
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    				    <h5 class="h3 text-right" style="color: #FFF; width: 100%; color: #86acff">Access to data</h5>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-9 d-flex align-items-stretch">
    				    <ul style="color: #DDD;">
                            <li>Command usage is visible through the <strong>-leaderboard</strong> command, however this only shows the users name</li>
                            <li>Data stored for user settings is only visible by the user who stored it (when interacting with related commands)</li>
                            <li>Data stored for guild settings is only visible by users on that guild which have access to manage the bot</li>
                            <li>Only data that is necessary will be shown on the bot, everything else remains private</li>
                            <li>We use openweathermap.org for weather data <code>(-temp)</code>, no personal information is shared.</li>
                        </ul>
                    </div>
    			</div>
    			<div class="row" style="width: 100%; text-align: left; padding-bottom: 30px">
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    				    <h5 class="h3 text-right" style="color: #FFF; width: 100%; color: #86acff">Removal and Contact</h5>
    				</div>
                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-9 d-flex align-items-stretch">
    				    <ul style="color: #DDD;">
                            <li>If you would like to remove your data, you can <a href="https://bot.thefakeworld.net/discord">Join the Support Server</a> and send a message to <strong>ApolloTheSnek#0427</strong></li>
                            <li>If you have any questions or concerns about the bot, you can <a href="https://bot.thefakeworld.net/discord">Join the Support Server</a> and send a message to <strong>ApolloTheSnek#0427</strong>
                            <li>For an alternative method of contact, you can send an email to <a href="mailto:support@thefakeworld.net">support@thefakeworld.net</a></li>
                        </ul>
                    </div>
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
</body>
</html>
