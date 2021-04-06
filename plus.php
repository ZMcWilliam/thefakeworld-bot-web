<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

$nav_text = "TheFakeWorld Bot • Plus";
$nav_tab = "plus";
$head_title = "TheFakeWorld Bot • Plus";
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
            z-index: -1;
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
                padding-top: 3% !important;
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
    </style>
    <style>
        @media (min-width: 61rem){
        .ptr-cost-amount {
            line-height: 1.25 !important;
        }}
        @media (min-width: 61rem){
        .ptr-cost-amount {
            font-size: 2.125rem !important;
        }}
        .ptr-cost-amount {
            color: rgb(36, 30, 18);
            font-family: Walsheim, sans-serif;
            margin: 0px;
            position: relative;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            text-align: center;
            font-weight: 700 !important;
            font-size: 1.625rem !important;
            line-height: 1.25 !important;
        }
    
        .ptr-cost-month {
            color: rgb(112, 108, 100);
            font-family: aktiv-grotesk, sans-serif;
            letter-spacing: 0.1em;
            margin: 0px;
            position: relative;
            text-transform: uppercase;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            text-align: center;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            line-height: 1.5 !important;
        }
        @media (min-width: 61rem){
        .ptr-cost {
            margin-bottom: 1rem;
        }}
        .ptr-cost {
            box-sizing: border-box;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            padding: 0rem;
            margin: 0rem 0rem 0.5rem;
        }
        .ptr-card {
            -webkit-box-align: stretch;
            align-items: stretch;
            place-content: flex-start;
            box-sizing: border-box;
            display: flex;
            flex-flow: column nowrap;
            height: 100%;
            -webkit-box-pack: start;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            padding: 0rem;
            margin: 0rem;
        }
        @media (min-width: 61rem) {
        .ptr-join {
            margin-bottom: 1.5rem;
        }}
        .ptr-join {
            box-sizing: border-box;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            padding: 0rem;
            margin: 0rem 0rem 0.5rem;
        }
        .ptr-join-div {
            box-sizing: border-box;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            text-align: center;
            padding: 0rem;
            margin: 0rem;
        }
        #component-playground a, .reactWrapper a {
            text-decoration: none;
            cursor: pointer;
        }
        .ptr-join-link {
            -webkit-box-align: center;
            align-items: center;
            backface-visibility: hidden;
            background-color: rgb(82, 118, 203);
            border-radius: 9999px;
            border: 1px solid rgb(82, 118, 203);
            box-sizing: border-box;
            cursor: pointer;
            display: inline-flex;
            font-weight: 500;
            height: unset;
            -webkit-box-pack: center;
            justify-content: center;
            padding: 0.78125rem 1.5rem;
            position: relative;
            pointer-events: unset;
            text-align: center;
            text-decoration: none;
            text-transform: none;
            transition: all 300ms cubic-bezier(0.19, 1, 0.22, 1) 0s;
            user-select: none;
            white-space: unset;
            width: unset;
            color: rgb(255, 255, 255) !important;
            font-size: 1rem !important;
        }
        .ptr-perks {
            text-align: left;
            padding-right: 5px;
        }
        .ptr-perks strong {
            font-weight: 700;
        }

        .card-featured {
        	border-top: 3px solid #33353F;
        }

        .card-featured-info {
        	border-color: #86ACFF;
        }

        .card-featured-info .card-header {
        	color: #86ACFF;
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
        .card-content p {
            color: #DDDDDD;
        }
        code {
            color: #86ACFF;
        }
        span {
            color: #86ACFF;
            font-weight: 600;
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
    						<h1 class="title">TheFakeWorld Plus</h1>
    						<p style="color: #FFF;" class="subtitle">If you would like to support TheFakeWorld bot and help us grow please consider supporting us on Patreon!</p>
                            <a href="https://www.patreon.com/thefakeworld/membership" class="mx-auto"><img alt="Become a Patron" src="https://c5.patreon.com/external/logo/become_a_patron_button.png"></a>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    	<div class="container mx-auto" style="padding-top: 3%;">
    		<div class="container header mx-auto" style="padding-top: 15px; width: 100%">
    			<div class="row align-items-center mx-auto" style="width: 100%;">
    				<div class="container plus-features mx-auto">
    					<div class="row">
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    							<div class="card" style="background-image: linear-gradient(#86acff 0%, #86acff 10%, #FFFFFF 10%); margin-bottom: 40px;">
    								<img class="card-img-top" src="/img/Patreon_1.png">
    								<div style="background-color: #FFF; border-radius: 15px;">
    									<div class="ptr-card">
    										<div class="ptr-cost">
    											<div class="ptr-cost-amount">$1</div>
    											<div class="ptr-cost-month">per month</div>
    										</div>
    										<div class="ptr-join">
    											<div class="ptr-join-div">
    												<a class="ptr-join-link" href="https://www.patreon.com/join/thefakeworld/checkout?rid=6018744" target="_blank">Join</a>
    											</div>
    										</div>
    										<div class="ptr-perks">
    											<ul>
    												<li><strong>Patreon </strong>role on TheFakeWorld's Discord</li>
    											</ul>
    											<br>
    											<ul>
    												<li>Access to the exclusive donators channel in TheFakeWorld's Discord</li>
    											</ul>
    										</div>
    									</div>
    								</div>
    							</div>
    							<br><br>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    							<div class="card" style="background-image: linear-gradient(#22aa66 0%, #22aa66 10%, #FFFFFF 10%); margin-bottom: 40px;">
    								<img class="card-img-top" src="/img/Patreon_2.png">
    								<div style="background-color: #FFF; border-radius: 15px;">
    									<div class="ptr-card">
    										<div class="ptr-cost">
    											<div class="ptr-cost-amount">$5</div>
    											<div class="ptr-cost-month">per month</div>
    										</div>
    										<div class="ptr-join">
    											<div class="ptr-join-div">
    												<a class="ptr-join-link" href="https://www.patreon.com/join/thefakeworld/checkout?rid=6018745" target="_blank">Join</a>
    											</div>
    										</div>
    										<div class="ptr-perks">
    											<ul>
    												<li>Everything from previous tiers</li>
    											</ul>
    											<br>
    											<ul>
    												<li><strong>TFW Plus&nbsp;</strong>for 1 of your servers</li>
    											</ul>
    											<br>
    											<ul>
    												<li><strong>Bot Supporter&nbsp;</strong>role on TheFakeWorld's Discord</li>
    											</ul>
    										</div>
    									</div>
    								</div>
    							</div>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    							<div class="card" style="background-image: linear-gradient(#F8EF67 0%, #F8EF67 10%, #FFFFFF 10%); margin-bottom: 40px;">
    								<img class="card-img-top" src="/img/Patreon_3.png">
    								<div style="background-color: #FFF; border-radius: 15px;">
    									<div class="ptr-card">
    										<div class="ptr-cost">
    											<div class="ptr-cost-amount">$12</div>
    											<div class="ptr-cost-month">per month</div>
    										</div>
    										<div class="ptr-join">
    											<div class="ptr-join-div">
    												<a class="ptr-join-link" href="https://www.patreon.com/join/thefakeworld/checkout?rid=6018746" target="_blank">Join</a>
    											</div>
    										</div>
    										<div class="ptr-perks">
    											<ul>
    												<li>Everything from previous tiers</li>
    											</ul>
    											<br>
    											<ul>
    												<li><strong>TFW Plus </strong>for 4 of your servers</li>
    											</ul>
    										</div>
    									</div>
    								</div>
    							</div>
    							<br><br>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex align-items-stretch">
    							<div class="card" style="background-image: linear-gradient(#A572B2 0%, #A572B2 10%, #FFFFFF 10%); margin-bottom: 40px;">
    								<img class="card-img-top" src="/img/Patreon_4.png">
    								<div style="background-color: #FFF; border-radius: 15px;">
    									<div class="ptr-card">
    										<div class="ptr-cost">
    											<div class="ptr-cost-amount">$20</div>
    											<div class="ptr-cost-month">per month</div>
    										</div>
    										<div class="ptr-join">
    											<div class="ptr-join-div">
    												<a class="ptr-join-link" href="https://www.patreon.com/join/thefakeworld/checkout?rid=6018920" target="_blank">Join</a>
    											</div>
    										</div>
    										<div class="ptr-perks">
    											<ul>
    												<li>Everything from previous tiers</li>
    											</ul>
    											<br>
    											<ul>
    												<li><strong>TFW Plus </strong>for 8 of your servers</li>
    											</ul>
    											<br>
    											<ul>
    												<li><strong>Mystical </strong>rank on TheFakeWorld's Minecraft server</li>
    											</ul>
    										</div>
    									</div>
    								</div>
    							</div>
    							<br><br>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>

    	<div class="container">
    		<div class="row justify-content-center">
    			<div class="row align-items-center">
    				<div class="">
    					<h5 class="h3 text-center" style="color: #FFF;">Features of Plus</h5>
    					<br>
    					<div class="card-body text-center">
    						<div class="container plus-features">
    							<div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3 row-cols-xxl-3 g-2 g-lg-3 doc">
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Access to Music</h4>
    											<p class="card-text">Get full access to TheFakeWorld's music features in your server.</p>
                                                <ul style="text-align: left">
                                                    <li>Access to all music commands for all of your members</li>
                                                    <li>A max queue length of <span>500 songs</span> at a time instead of 100</li>
                                                </ul>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Upgraded Limits</h4>
    											<p class="card-text">Upgraded limits for music-related commands:</p>
                                                <ul style="text-align: left">
                                                    <li>Queue songs up to <span>5 hours</span> instead of 30 minutes</li>
                                                    <li>Queue up to <span>500 songs</span> at a time instead of 20</li>
                                                    <li>Queue playlists with up to <span>1000 songs</span> instead of 15</li>
                                                </ul>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Exclusive Badges</h4>
    											<p class="card-text">Special badges across different places on the bot</p>
                                                <ul style="text-align: left">
                                                    <li>A special badge to show your support on your <code>-profile</code></li>
                                                    <li>A special badge to show your support on <code>-serverinfo</code></li>
                                                </ul>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Lowered Cooldowns</h4>
    											<p class="card-text">On commands which have a cooldown, timers will be a third of what they were!</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Support Server Perks</h4>
    											<p class="card-text">Gain access to an exclusive donators channel and have show seperately in the list of members!</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Priority Support</h4>
    											<p class="card-text">We will try to get to your questions as soon as we can!<br>Our main focus is to ensure everyone is happy</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Mystical Rank</h4>
    											<p class="card-text">Supporters of $20 per month will get the Mystical rank on our Minecraft server!</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Beta Access</h4>
    											<p class="card-text">Get access to beta test some features when we are working on them</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    								<div class="col">
    									<div class="card card-featured card-featured-info">
    										<div class="card-body">
    											<h4 class="card-title">Customisation</h4>
    											<p class="card-text">Customise your embed color when using commands</p>
    										</div>
    									</div>
    									<br><br>
    								</div>
    							</div>
    						</div>
    					</div>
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
