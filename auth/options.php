    <style>
        html,body {
            width:100%;
            height:100%;
            margin:0;
            font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;
            background:#202225;
            color:#FFF;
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
        
#wrapper {
    display: table
}
#main {
    display: table-cell;
    /*vertical-align: middle;*/
    text-align:center
}
    </style>
    <div style="height: 100%; width: 100%">
        <br><br><br><br><br><br>
        <div id="wrapper" style="height: 100%; width: 100%">
            <div id="main">
                <span style="font-size: 20px;">Choose an option:</span>
                <br><br>
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=bug')" id="button" style="padding-right: 20px">Bug Reports</button>
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=suggest')" id="button">Suggestions</button> 
                <button onclick="window.location.replace('https://bot.thefakeworld.net/auth/?option=towns')" id="button" style="padding-left: 20px">Town Applications</button> 
            </div>
        </div>
    </div>