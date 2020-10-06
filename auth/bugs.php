  <style>
    * {
      font-family: Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;
      font-size: 110%;
    }
    input {
      height: 50px;
      width: 70%;
      background: #FFFFFF;
      border: 3px solid #2C2F33;
    }
    input.main {
      border-radius: 5px;
    }
    input.steps {
      border-radius: 5px 5px 5px 5px;
    }
    input:required:invalid {
      border: 2.8px solid #f45962;
    }
    button {
      padding: 10px;
      background: #24aa66;
      border-radius: 12px;
      border: 0px solid white;
      color: white;
    }
    button:hover {
      padding: 8px;
    }
    .places {
      padding: 0.5%;
      margin: 0px 7% 0px 7%;
      border: 2.8px solid #2C2F33;
      border-radius: 12px;
      background: white;
      width: 68.5%;
    }
    .stepnum {
      padding: 8.45px;
      border-radius: 5px 0px 0px 5px;
      display: inline-block;
      font-size: 100%;
    }
    .step {
      margin: 0.5% 10% 0% 10%;
      font-size: 100%;
    }
    .steps {
      padding: 0px;
      font-size: 100%;
    }
    .title {
      text-align: left;
      font-size: 130%;
    }
    .info {
      margin: 0% 15% 0.8% 15%;
    }
    .nicebtn {
      opacity:1;
      line-height:1.4;
      text-align:center;
      min-width:100px;
      font-size:18px;
      padding:15px;
      color:#fff;
      background-color:#34495e;
      font-weight:700;
      text-transform:uppercase;
      display:inline-block;
      transition: opacity .25s ease-in-out;
      -moz-transition: opacity .25s ease-in-out;
      -webkit-transition: opacity .25s ease-in-out;
    }
    .nicebtn:hover {
      opacity:0.8;
      padding:15px;
     }
    .copybtn {
      opacity:1;
      lign-height: 1.4;
      text-align:center;
      min-width:100px;
      font-size:110%;
      margin-left: auto;
      margin-right: auto;
      padding:12px;
      color:#fff;
      background-color:#34495e;
      font-weight:700;
      text-transform:uppercase;
      margin-top:10px;
      margin-bottom:10px;
      display:inline-block;
      transition: opacity .25s ease-in-out;
      -moz-transition: opacity .25s ease-in-out;
      -webkit-transition: opacity .25s ease-in-out;
    }
    .copybtn:hover {
      opacity:0.8;
      padding:12px;
     }
     .clntinfo {
       display: inline-block;
     }
     .syntaxinput {
       width: 60%;
     }
     button:focus {outline:0;}
     input:focus {outline:0;}
  </style>
  <style id="places"></style>
  <style id="too-long"></style>
  <style id="places-border"></style>
  <style id="nodisplay"></style>
  
  <br>
  <div class="info">
    <strong class="title">Description</strong><br>
    Describe your bug so we can get the basic idea of what is happening.<br>- Example: "Breaking blocks in survival causes the chunk to reset" (not a real bug)<br>
  </div>
  <center>
    <input class="main" id="description" required><br>
  </center><br>
    <div class="info">
      <strong class="title">Place</strong><br>
      Please pick the location in which your error is coming from.<br>
    </div>
  <center>
    <div class="places">
      <button class="plceS nicebtn placebtn" onclick="set_place('S');">Survival</button>
      <button class="plceC nicebtn placebtn" onclick="set_place('C');">Creative</button>
      <button class="plceB nicebtn placebtn" onclick="set_place('B');">Skyblock</button>
      <button class="plceL nicebtn placebtn" onclick="set_place('L');">Lobby</button>
      <button class="plceA nicebtn placebtn" onclick="set_place('A');">All Servers</button>
      <button class="plceW nicebtn placebtn" onclick="set_place('W');">Website</button>
      <button class="plceR nicebtn placebtn" onclick="set_place('R');">Bot</button>
    </div><br>
  </center>
    <div class="info">
      <strong class="title">Steps to Reproduce</strong><br>
      Write the steps in order of how we will be reproducing the bug you have. To add or remove steps use the good buttons below!<br>
    </div>
  <center>
    <button class="nicebtn" onclick="add_step();">+ Add</button>
    <button class="nicebtn"  onclick="remove_step();">- Remove</button><br>
    <div id="steps"></div>
  </center><br>
    <div class="info">
      <strong class="title">Expected Result</strong><br>
      What <strong>should</strong> happen when following the steps? (if the bug didn't occur)<br>
    </div>
  <center>
    <input class="main" id="expected" required><br>
  </center><br>
    <div class="info">
      <strong class="title">Actual Result</strong><br>
      What <strong>actually</strong> happens when following the steps?<br>
    </div>
  <center>
    <input class="main" id="actual" required><br>
  </center><br>
      <div class="info dispnull">
        <strong class="title dispnull">Client Infomation</strong><br>
        <div id="clntvrsntxt" class="dispnull"></div>
    </div>
  <center>
    <input class="main dispnull" id="client" required><br>
  </center><br class="dispnull">
    <div class="info dispnull">
      <strong class="title dispnull">System Settings</strong><br class="dispnull">
      <div class="dispnull">Your system settings, OS, and version. Include hardware if you feel it's nessassary.</div>
    </div>
  <center class="dispnull">
    <input class="main dispnull" id="system" required><br class="dispnull">
  </center><br class="dispnull">
    <div class="info">
      <strong class="title">Submitting</strong><br class="dispnull"><br>
    Click the submit button<br>
    OR : Copy the text below and send it in the <div style="font-size: 100%; display: inline-block; color: #7289da; font-weight: 600;">#bug-reports</div> channel.<br>
    </div>
  <center>
    <form method="post" action="push_item.php">
        <input class="main syntaxinput" id="output" name="data" readonly>
        <input name="user" readonly style="display: none" id="userform">
        <input name="is_bug" readonly style="display: none" value="bug">
        <button class="copybtn" type="submit" id="copybtn">SUBMIT</button>
    </form>
  </center><br><br><br><br>
  <script>
    var steps = 1
    var place = ""
    function add_step() {
      var values = []
      for (var i = 1; i < steps; i++) {
        values.push(document.getElementById("instep" + i).value)
      }
      addon = "<div class='step' id='step" + steps + "'><div class='stepnum'><strong>Step " + steps + "</strong></div><input class='steps' id='instep" + steps + "' required></input></div>";// .toHtmlObject;
      document.getElementById("steps").innerHTML = document.getElementById("steps").innerHTML + addon
      steps++
      for (var i = 1; i <= values.length; i++) {
        document.getElementById("instep" + i).value = values[i - 1]
      }
    }
    function remove_step() {
      if (steps > 2) {
        steps--
        document.getElementById("step" + steps).parentNode.removeChild(document.getElementById("step" + steps));
      }
    }
    add_step()
    add_step()
    add_step()
    function set_place(pl) {
      place = pl;
      if (place == "N") {
        document.getElementById("clntvrsntxt").innerText = "The infomation about your software/client.";
      } else if ((place == "S") || (place == "C") || (place == "B")) {
        document.getElementById("clntvrsntxt").innerText = "The version/build of Minecraft you're using, include any mods you are using with their version aswell.";
      } else if (place == "W") {
        document.getElementById("clntvrsntxt").innerText = "The version and name of the browser you are using.";
      } else if (place == "R") {
        document.getElementById("clntvrsntxt").innerText = "The version of";
      }
    }
    window.Clipboard = (function(window, document, navigator) {
        var textArea, copy, range, selection;
        copy = function(text) {
          textArea = document.createElement('textArea');
          textArea.value = text;
          document.body.appendChild(textArea);
          if (navigator.userAgent.match(/ipad|iphone/i)) {
              range = document.createRange();
              range.selectNodeContents(textArea);
              selection = window.getSelection();
              selection.removeAllRanges();
              selection.addRange(range);
              textArea.setSelectionRange(0, 999999);
          } else {
              textArea.select();
          }
          document.execCommand('copy');
          document.body.removeChild(textArea);
        };
        return {
            copy: copy
        };
    })(window, document, navigator);
    function copy() {
      if (navigator.userAgent.match(/ipad|iphone/i)) {
          Clipboard.copy(document.getElementById("output").value)
      } else {
        document.getElementById("output").select();
        document.execCommand("copy");
      }
    }
    places = document.getElementById("places");
    places_border = document.getElementById("places-border");
    nodisplay = document.getElementById("nodisplay");
    function update() {
      if (place == "S") {
        places.innerHTML = ".plceS {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "C") {
        places.innerHTML = ".plceC {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "B") {
        places.innerHTML = ".plceB {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "L") {
        places.innerHTML = ".plceL {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "A") {
        places.innerHTML = ".plceA {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "W") {
        places.innerHTML = ".plceW {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "W") {
        places.innerHTML = ".plceW {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (place == "R") {
        places.innerHTML = ".plceR {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = ".dispnull { display: none; }";
      } else if (place == "N") {
         places_border.innerHTML = ".places {border: 2.8px solid #f45962}";
         nodisplay.innerHTML = ".dispnull { display: none; }";
      }
      var stepstext = document.getElementById("instep1").value;
      var stepstext2 = document.getElementById("instep1").value;
      for (var i = 2; i < steps; i++) {
        stepstext = stepstext + "&" + document.getElementById("instep" + i).value;
        stepstext2 = stepstext2 + " " + document.getElementById("instep" + i).value;
      }
      var description = document.getElementById("description").value;
      var expected = document.getElementById("expected").value;
      var actual = document.getElementById("actual").value;
      var client = document.getElementById("client").value;
      var system = document.getElementById("system").value;
      var check = description + expected + actual + client + system + stepstext2
      if (place == "R") {
        client = "Not Applicable";
        system = "Not Applicable";
      }
      var output = "-bug report " + place + "|" + description + "|" + stepstext + "|" + expected + "|" + actual + "|" + client + "|" + system
      if ((check.includes("|")) || (check.includes("&"))) {
        document.getElementById("output").value = 'You may not use "|" or "&"!';
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      } else {
        document.getElementById("too-long").innerHTML = "";
      }
      if (output.length <= 1700) {
        document.getElementById("too-long").innerHTML = "";
      } else {
        document.getElementById("output").value = "TEXT TOO LONG, you have " + output.length + "/1700 characters used!"
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      }
      if ((description != "") && (expected != "") && (actual != "") && (client != "") && (system != "") && (place != "N")) {
        if (!(check.includes("|")) || !(check.includes("&"))) {
          document.getElementById("output").value = output;
        }
        if (output.length <= 1700) {
          document.getElementById("output").value = output;
        }
      } else {
        document.getElementById("output").value = "";
      }
    }
    set_place("N")
    setInterval(update, 100)
  </script>
