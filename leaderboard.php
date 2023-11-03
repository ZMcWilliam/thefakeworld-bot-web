<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";
$nav_text = "TheFakeWorld Bot • Leaderboard";
$nav_tab = "leaderboard";
$head_title = "TheFakeWorld Bot • Leaderboard";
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
        @media (max-width: 410px) {
            .zpad-sm {
                padding-left: 0px;
                padding-right: 0px;
            }
        }
        strong {
            font-weight: 600;
        }
        code {
            color: #dddddd;
        }
        .ldb .card {
            background-color: #343A40;
            width: 100%;
        }
        .ldb-title {
            font-weight: 600;
            font-size: 30px;
            margin-top: 10px;
            text-align: center;
            color: #FFFFFF;
            font-family: poppins;
        }
        .ldb-table {
            color: #DDDDDD !important;
        }
        .ldb-table td, .ldb-table th {
            border-top: 0 !important;
        }
        .ldb-table .cf {
            padding-left: 15px;
        }
        .ldb-table .cl {
            padding-right: 15px;
        }
        .ldb-img {
            display: inline;
            max-width: 20px;
            margin-right: 10px;
        }
        .ldb-img-hover {
            display: none;
            max-width: 20px;
            margin-right: 10px;
        }
        tbody, td, tfoot, th, thead, tr {
            border: none;
        }


        .l-table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
        }

        .l-table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.05);
        }

        table.l-table-sm th, table.l-table-sm td {
            padding-top: .6rem;
            padding-bottom: .6rem;
        }

        .l-table-sm td, .l-table-sm th {
            padding: .3rem;
        }
        .l-table td, .l-table th {
            padding: .75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }

        .l-table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.05);
        }  
        
        table.l-table-sm th, table.l-table-sm td {
            padding-top: .6rem;
            padding-bottom: .6rem;
        }

        table.l-table-sm th, table.l-table-sm td {
            padding-top: .6rem;
            padding-bottom: .6rem;
        }

        .l-table-sm td, .l-table-sm th {
            padding: .3rem;
        }
        .l-table td, .l-table th {
            padding: .75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }
        table td {
            font-size: .9rem;
            font-weight: 300;
        }
    </style>
</head>

<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/templates/nav.php"); ?>
    <?php 
        $db = get_bot_db();
        $data = $db->query("SELECT data FROM bot_data WHERE id = 'leaderboard'")->fetch_assoc();
        $leaderdata = json_decode($data["data"], true);
        $l_uses = $leaderdata["uses"];
        $l_bread = $leaderdata["bread"];
        $l_breadsent = $leaderdata["sentbread"];
        $l_breadrecieved = $leaderdata["recievedbread"];

        function get_leaderboard($l_list) {
            $u = 0;
            foreach ($l_list as $l_user) {
                $u += 1;
                echo "<tr>";
                    // echo "<td>" . $u . ".</td>";
                    // echo "<td></td>";
                    // echo "<td>" . clean($l_user["name"]) . "</td>";
                    // echo "<td>" . $l_user["amount"] . "</td>";

                    echo "<td class='cf' style='width: 1px'>" . $u . ".</td>";
                    echo "<td style='width: 1px; padding-left: 0px; padding-right: 0px;'><img src='" . $l_user["avatar"] . "' class='rounded-circle img-fluid ldb-img' onerror='this.onerror=null; this.src=\"/img/noavatar.png\"'></td>";
                    echo "<td>" . clean($l_user["name"]) . "</td>";
                    echo "<td style='width: 1px; text-align: right' class='cl'><strong>" . $l_user["amount"] . "</strong></td>";
                echo "</tr>";
            }
        }
    ?>
    <div class="background">
        <img class="backgroundImage" src="/img/Banner-Compact.png" />
    	<div class="container">
    		<div class="container header" style="padding-top: 15px">
    			<div class="row justify-content-center">
    				<div class="row align-items-center">
    					<div class="col text-center">
    						<h1 class="title">Leaderboard</h1>
    						<p style="color: #FFF;" class="subtitle">Here are some statistics from the <code>-leaderboard</code> command!</p>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    	<div class="container mx-auto zpad-sm" style="padding-top: 6%;">
    		<div class="container header mx-auto zpad-sm" style="padding-top: 15px; width: 100%">
    			<div class="row align-items-center mx-auto" style="width: 100%;">
    				<div class="container ldb mx-auto">
    					<div class="row">
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex mx-auto align-items-stretch">
    							<div class="card" style="margin-bottom: 40px;">
    								<div class="card-content">
                                        <h1 class="ldb-title">Commands Used</h1>
                                        <table class="l-table l-table-striped l-table-sm ldb-table">
                                          <tbody>
                                            <?php get_leaderboard($l_uses); ?>
                                          </tbody>
                                        </table>
    								</div>
    							</div>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex mx-auto align-items-stretch">
    							<div class="card" style="margin-bottom: 40px;">
    								<div class="card-content">
                                        <h1 class="ldb-title">Total Bread</h1>
                                        <table class="l-table l-table-striped l-table-sm ldb-table">
                                          <tbody>
                                            <?php get_leaderboard($l_bread); ?>
                                          </tbody>
                                        </table>
    								</div>
    							</div>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex mx-auto align-items-stretch">
    							<div class="card" style="margin-bottom: 40px;">
    								<div class="card-content">
                                        <h1 class="ldb-title">Bread Sent</h1>
                                        <table class="l-table l-table-striped l-table-sm ldb-table">
                                          <tbody>
                                            <?php get_leaderboard($l_breadsent); ?>
                                          </tbody>
                                        </table>
    								</div>
    							</div>
    						</div>
    						<div class="col-sm-12 col-md-12 col-lg-6 col-xl-3 d-flex mx-auto align-items-stretch">
    							<div class="card" style="margin-bottom: 40px;">
    								<div class="card-content">
                                        <h1 class="ldb-title">Bread Recieved</h1>
                                        <table class="l-table l-table-striped l-table-sm ldb-table">
                                          <tbody>
                                            <?php get_leaderboard($l_breadrecieved); ?>
                                          </tbody>
                                        </table>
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
