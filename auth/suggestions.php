<style>
    * {
      font-family: Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;
      font-size: 110%;
      color: white;
    }
    input {
      height: 50px;
      width: 70%;
      background: #FFFFFF;
      border: 3px solid #2C2F33;
      color: black;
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
    textarea {
      height: 150px;
      width: 70%;
      background: #FFFFFF;
      border: 3px solid #2C2F33;
      color: black;
    }
    textarea.main {
      border-radius: 5px;
    }
    textarea.steps {
      border-radius: 5px 5px 5px 5px;
    }
    textarea:required:invalid {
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
    .places, .wantages {
      padding: 0.5%;
      margin: 0px 7% 0px 7%;
      border: 2.8px solid #2C2F33;
      background: #FFFFFF;
      border-radius: 12px;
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
  <style id="wantages"></style>
  <style id="wantages_border"></style>
  <style id="too-long"></style>
  <style id="places-border"></style>
  <style id="nodisplay"></style>
  
    <br>
  <div class="info">
    <strong class="title">Title</strong><br>
    This is so we can differenciate yours from other suggestions. (Max 40 characters)<br>
  </div>
  <center>
    <input class="main" id="title" required><br>
  </center><br>
    <div class="info">
      <strong class="title">Place</strong><br>
      Where should this be implemented? Please specify in description if Other<br>
    </div>
  <center>
    <div class="places">
      <button class="plceS nicebtn" onclick="set_place('S');">Survival</button>
      <button class="plceC nicebtn" onclick="set_place('C');">Creative</button>
      <button class="plceB nicebtn" onclick="set_place('B');">Skyblock</button>
      <button class="plceL nicebtn" onclick="set_place('L');">Lobby</button>
      <button class="plceA nicebtn" onclick="set_place('A');">All Servers</button>
      <button class="plceW nicebtn" onclick="set_place('W');">Website</button>
      <button class="plceR nicebtn" onclick="set_place('R');">Bot</button>
      <button class="plceD nicebtn" onclick="set_place('D');">Discord</button>
      <button class="plceO nicebtn" onclick="set_place('O');">Other</button>
    </div><br>
  </center><br>
    <div class="info">
      <strong class="title">Necessity</strong><br>
      How much do you want this to be added?<br><br>
      <table style="font-size:80%;">
        <tr>
          <td>Very Low</td>
          <td>Just consider it.</td>
        </tr>
        <tr>
          <td>Low</td>
          <td>It could be nice.</td>
        </tr>
        <tr>
          <td>Medium</td>
          <td>I mildly want this.</td>
        </tr>
        <tr>
          <td>High</td>
          <td>I really want this.</td>
        </tr>
        <tr>
          <td>Very High</td>
          <td>The server needs this.</td>
        </tr>
        <tr>
          <td>----------------</td>
          <td>----------------</td>
        </tr>
      </table>
    </div>
  <center>
    <div class="wantages">
      <button class="want0 nicebtn" onclick="set_wantage('0');">Very Low</button>
      <button class="want1 nicebtn" onclick="set_wantage('1');">Low</button>
      <button class="want2 nicebtn" onclick="set_wantage('2');">Medium</button>
      <button class="want3 nicebtn" onclick="set_wantage('3');">High</button>
      <button class="want4 nicebtn" onclick="set_wantage('4');">Very High</button>
    </div><br>
  </center>
    <div class="info">
      <strong class="title">Description</strong><br>
      Go into high detail about your suggestion so we can get the idea you have.<br>
    </div>
  <center>
    <textarea class="main" id="description" required></textarea><br>
  </center><br>
    <div class="info">
      <strong class="title">Submitting</strong><br>
    Click the submit button<br>
    OR : Copy the text below and send it in the <div style="font-size: 100%; display: inline-block; color: #7289da; font-weight: 600;">#suggestions</div> channel.<br>
    </div>
  <center>
    <form method="post" action="push_item.php">
        <input class="main syntaxinput" id="output" name="data" readonly>
        <input name="user" readonly style="display: none" id="userform">
        <input name="is_suggestion" readonly style="display: none" value="suggestion">
        <button class="copybtn" type="submit" id="copybtn">SUBMIT</button>
    </form>
  </center><br><br><br><br>
  <script>
    var steps = 1
    var place = "N"
    var wantage = "N"
    function set_place(pl) {
      place = pl;
    }
    function set_wantage(wt) {
      wantage = wt;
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
    wantages = document.getElementById("wantages");
    wantages_border = document.getElementById("wantages_border");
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
      } else if (place == "R") {
        places.innerHTML = ".plceR {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = ".dispnull { display: none; }";
      } else if (place == "D") {
        places.innerHTML = ".plceD {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = ".dispnull { display: none; }";
      } else if (place == "O") {
        places.innerHTML = ".plceO {background: #86acff}";
        places_border.innerHTML = "";
        nodisplay.innerHTML = ".dispnull { display: none; }";
      } else if (place == "N") {
         places_border.innerHTML = ".places {border: 2.8px solid #f45962}";
         nodisplay.innerHTML = ".dispnull { display: none; }";
      }
      if (wantage == 0) {
        wantages.innerHTML = ".want0 {background: #86acff}";
        wantages_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (wantage == 1) {
        wantages.innerHTML = ".want1 {background: #86acff}";
        wantages_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (wantage == 2) {
        wantages.innerHTML = ".want2 {background: #86acff}";
        wantages_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (wantage == 3) {
        wantages.innerHTML = ".want3 {background: #86acff}";
        wantages_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (wantage == 4) {
        wantages.innerHTML = ".want4 {background: #86acff}";
        wantages_border.innerHTML = "";
        nodisplay.innerHTML = "";
      } else if (wantage == "N") {
        wantages_border.innerHTML = ".wantages {border: 2.8px solid #f45962}";
        nodisplay.innerHTML = ".dispnull { display: none; }";
      }
      for (var i = 2; i < steps; i++) {
        stepstext = stepstext + "&" + document.getElementById("instep" + i).value;
      }
      var description = document.getElementById("description").value;
      var title = document.getElementById("title").value;
      var check = title + description
      var output = "-suggest create " + place + "|" + wantage + "|" + title + "|" + description
      if ((check.includes("|")) || (check.includes("&"))) {
        document.getElementById("output").value = 'You may not use this character, "|"!';
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      } else {
        document.getElementById("too-long").innerHTML = "";
      }
      if (title.length <= 40) {
        document.getElementById("too-long").innerHTML = "";
      } else {
        document.getElementById("output").value = "TITLE TOO LONG " + output.length + "/40 characters used!"
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      }
      if (output.length <= 1700) {
        document.getElementById("too-long").innerHTML = "";
      } else {
        document.getElementById("output").value = "TEXT TOO LONG, you have " + output.length + "/1700 characters used!"
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      }
      if ((description != "") && (title != "")) {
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
    setInterval(update, 100)
  </script>
