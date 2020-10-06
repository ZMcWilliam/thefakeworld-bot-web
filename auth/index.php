<html data-inboxsdk-session-id="1581645746122-0.01445500401144284"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
    <title>TheFakeWorld</title>
    <script src="lwd.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        let user;
        let discord = new LoginWithDiscord({ cache: true, clientID: "398344371201769473", scopes: [Scope.Identify, Scope.Connections, Scope.Email, Scope.GuildsJoin] });
        discord.onlogin = async () => {
            document.getElementById('loady').style.display = '';
        	document.getElementById("login").style.display = "none";
        	document.getElementById("loaded").style.display = null;
        	try {
        	    user = await discord.fetchUser();
        	}
        	catch {
        	    await discord.logout();
        	    window.location.replace('https://bot.thefakeworld.net/auth/')
        	}
        	<?php 
            if (!isset($_GET['option'])) {
                echo ' ';
            }
            else if ($_GET['option'] == "suggest") {
                echo 'document.getElementById("userform").value = (JSON.stringify(user)).toString();';
            } 
            else if ($_GET['option'] == "bug") {
                echo 'document.getElementById("userform").value = (JSON.stringify(user)).toString();';
            }
            else if ($_GET['option'] == "towns") {
                echo 'document.getElementById("userform").value = (JSON.stringify(user)).toString();';
            }
            ?>
        	let connections = await discord.fetchConnections(); 
        // 	await discord.joinGuild('X2cud7v');
        	$.ajax(
        	    { 
        	        type: "POST", 
        	        url: "registeruser.php", 
        	        data: { 
        	            uob: (JSON.stringify(user)).toString(), 
        	            cob: (JSON.stringify(connections)).toString() 
        	       } 
        	   }
        	).done(function( msg ) { console.log("Loaded."); });
        	document.getElementById("userpfp").src = user.avatarURL;
        	document.getElementById("userid").innerHTML = user.id;
        	document.getElementById("usertag").innerHTML = `<span class="username">${user.username}</span><span class="desc">${user.discriminator}</span>`;
        	document.getElementById("useremail").innerHTML = user.email;
        	document.getElementById("usermfa").classList.add(user.mfa_enabled ? "enabled" : "disabled");
        	document.getElementById("usermfa").innerHTML = `TFA ${user.mfa_enabled?"ENABLED":"DISABLED"}`;
        	document.getElementById('loady').style.display = 'none';
        	
            function refreshData(){      
                var display = document.getElementById("con_minecraft");
                var xmlhttp = new XMLHttpRequest();      
                xmlhttp.open("GET", "datasource.php?aim=m&user=280618116566745088");
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send();      
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState === 4 && this.status === 200) {
                        display.innerHTML = this.responseText;
                    } else {
                        display.innerHTML = "Loading...";
                    };
                }
            }
            
            function refreshData2(){      
                var display = document.getElementById("con_forum");
                var xmlhttp = new XMLHttpRequest();      
                xmlhttp.open("GET", "datasource.php?aim=f&user=280618116566745088");
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send();      
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState === 4 && this.status === 200) {
                        display.innerHTML = this.responseText;
                    } else {
                        display.innerHTML = "Loading...";
                    };
                }
            }
            
            function refreshData3(){      
                var display = document.getElementById("con_role");
                var xmlhttp = new XMLHttpRequest();      
                xmlhttp.open("GET", "datasource.php?aim=r&user=280618116566745088");
                xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xmlhttp.send();      
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState === 4 && this.status === 200) {
                        display.innerHTML = this.responseText;
                    } else {
                        display.innerHTML = "Loading...";
                    };
                }
            }

            refreshData();
            refreshData2();
            refreshData3();
            
            document.getElementById("con_discord").innerHTML = "Yes";
        };
        
        discord.onlogout = async () => {
        	document.getElementById("login").style.display = null;
        	document.getElementById("loaded").style.display = "none";
        };
        async function login() {
        	await discord.login();
        }
        async function logout() {
            document.getElementById('loady').style.display = '';
        	await discord.logout();
        	window.location.replace('https://bot.thefakeworld.net/auth/')
        }
    </script>
    <style>
        html,body {
            width:100%;
            height:100%;
            margin:0;
            font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;
            background:#202225;
            color:#FFF;
        }
        
        #login {
            background-color:#7289DA;
            border:none;
            position:absolute;
            top:10%;
            left:50%;
            transform:translate(-50%, -10%);
            border-radius:3px;
            cursor:pointer;
            font-size:15px;
            padding:15px 25px;
            font-weight:bold;
            text-transform:uppercase;
            color:#FFF !important
        }
        
        #loaded{
            height:100%;
            width:100%;
            display:grid;
            grid-template-columns:350px auto;
            grid-template-rows:230px auto;
            grid-template-areas:"user content" 
            "connections content"
        }
        
        #loaded .user {
            display:block;
            grid-area:user;
            width:100%;
            height:100%;
            background-color:#2f3136
        }
        
        #loaded .user .udata {
            line-height:128px;
            height:128px;
            margin:20px 20px 20px 20px
        }
    
        #loaded .user .udata #userpfp {
            position:relative;
            border-radius:1000px;
            height:90px
        }
        
        #loaded .user .udata .uinfo {
            margin-left:20px;
            display:inline-block;
            line-height:20px
        }

        #loaded .user .udata .uinfo #usertag{
            display:block
        }

        #loaded .user .udata .uinfo #usertag .username{
            font-size:30px
        }

        #loaded .user .udata .uinfo #usertag .desc{
            font-size:15px;
            opacity:.4
        }

        #loaded .user .udata .uinfo #usertag .desc::before{
            content:"#"
        }

        #loaded .user .udata .uinfo .extra{
            margin-top:-8px
        }

        #loaded .user .udata .uinfo .extra #userid{
            font-size:12px;
            opacity:.4
        }

        #loaded .user .udata .uinfo .extra #useremail{
            font-size:12px;
            opacity:.4
        }
        
        #loaded .user .udata .uinfo .extra #useremail::before{
            content:"- "
        }
        
        #loaded .user .udata .uinfo #usermfa{
            display:inline-block
        }
        
        #loaded .user .udata .uinfo #usermfa.enabled{
            border:none;
            border-radius:3px;
            cursor:pointer;
            font-size:15px;
            padding:10px 20px;
            font-weight:bold;
            text-transform:uppercase;
            color:#FFF !important;
            background-color:#43b581;
            vertical-align:middle
        }
        
        #loaded .user .udata .uinfo #usermfa.disabled{
            border:none;
            border-radius:3px;
            cursor:pointer;
            font-size:15px;
            padding:10px 20px;
            font-weight:bold;
            text-transform:uppercase;
            color:#FFF !important;
            display:inline-block;
            background-color:#f04747;
            vertical-align:middle
        }
        
        #loaded .user .udata .uinfo #logout{
            background-color:#7289DA;
            border:none;
            border-radius:3px;
            cursor:pointer;
            font-size:15px;
            padding:10px 20px;
            font-weight:bold;
            text-transform:uppercase;
            color:#FFF !important;
            vertical-align:middle
        }
        
        #loaded #connections{
            grid-area:connections;
            display:inline-block;
            overflow:auto;
            height:100%;
            width:100%;
            background-color:#2f3136
        }
        
        #loaded #connections .connection{
            padding:10px;
            display:inline-block;
            width:auto;
            margin:auto;
            width:calc((100%) - 45px);
            margin:10px;
            border:1px solid #202225;
            border-radius:3px;
            font-size: 16px;
        }
        
        #loaded #connections .connection .type{
            text-transform:uppercase;
            display:block
        }
        
        #loaded #connections .connection .type::after{
            content:":"
        }
        
        #loaded #content{
            grid-area:content;
            display:block;
            overflow:auto;
            height:100%;
            width:100%
        }
        
        
        #loady {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: #2C2F33;
            font-weight: bold;
            z-index: 10000000;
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
        
    </style>
</head>
<body data-gr-c-s-loaded="true" cz-shortcut-listen="true" style="height: 100vh">
    <button onclick="login()" id="login">login</button>
    <div id="loady" style="display: none">
        <div class="dot-flashing"></div>
    </div>
    <div id="loaded" style="display: none; height: 100vh">
        <div class="user" style="overflow: hidden">
            <div class="udata">
                <div>
                    <div style="display: inline">
                        <img id="userpfp" align="middle">
                        <div class="uinfo"><div id="usertag"></div></div>
                    </div>
                </div>
                <div style="height: 10px">&nbsp</div>
                <div class="uinfo">
                    <div id="usertag"></div>
                        <div class="extra" style="display: none">
                            <span id="userid"></span>
                            <span id="useremail"></span>
                        </div>
                    <div id="usermfa"></div>
                    <button onclick="logout()" id="logout">logout</button>
                </div>
            </div>
        </div>
        <div id="connections">
            <div class="connection" style="display: none">
                <span class="type">Linked Minecraft</span>
                <span class="name" id="con_minecraft">Loading...</span>
            </div>
            <div class="connection" style="display: none">
                <span class="type">Forum account</span></span>
                <span class="name" id="con_forum">Loading...</span>
            </div>
            <div class="connection" style="display: none">
                <span class="type">Role</span>
                <span class="name" id="con_role">Loading...</span>
            </div>
            <div class="connection" style="display: none">
                <span class="type">In Discord</span>
                <span class="name" id="con_discord">Loading...</span>
            </div>
        </div>
        <div class="content" style="overflow: auto; height: 100vh">
            <?php 
            $is_indexed = 1;
            if (!isset($_GET['option'])) {
                include("options.php");
                echo "</div>";
            }
            else if ($_GET['option'] == "suggest") {
                include("suggestions.php");
                echo "</div>";
                include("check.php");
            } 
            else if ($_GET['option'] == "bug") {
                include("bugs.php");
                echo "</div>";
                include("check.php");
            }
            else if ($_GET['option'] == "towns") {
                include("towns.php");
                echo "</div>";
                include("check.php");
            }
            else if ($_GET['option'] == "done") {
                include("done.php");
                echo "</div>";
            }
            ?>
    </div>
</body>
</html>