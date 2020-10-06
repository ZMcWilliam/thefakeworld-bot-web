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
            position:absolute;
            top:10%;
            left:50%;
            transform:translate(-50%, -10%);
        }
        
        #button {
            background-color:#7289DA;
            border:none;
            border-radius:3px;
            cursor:pointer;
            font-size:15px;
            padding:15px 25px;
            font-weight:bold;
            text-transform:uppercase;
            color:#FFF !important
        }
        
        .title {
            text-align: left;
            font-size: 130%;
        }
    
        .info {
            padding: 15px;
            width: 40%;
            background-color: #81c784;
            border-radius: 30px;
            margin-bottom: 20px;
        }
        
        #wrapper {
            display: table
        }
        #main {
            display: table-cell;
            vertical-align: middle;
            text-align:center
        }
    </style>
    <div style="height: 100%; width: 100%">
        <div id="wrapper" style="height: 100%; width: 100%">
            <div id="main">
                <center>
                    <div class="info">
                        <strong class="title">Submitted!</strong><br>
                        If the bot does not send it through please contact <strong>1Storm</strong> on Discord. <strong><span style="color: #ff4141;">Do not resubmit.</span></strong><br><br>
                    </div>
                </center>
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=bug')" id="button" style="padding-right: 20px">Bug Reports</button>
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=suggest')" id="button">Suggestions</button> 
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=towns')" id="button" style="padding-left: 20px">Town Applications</button> 
            </div>
        </div>
    </div>