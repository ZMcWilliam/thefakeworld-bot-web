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
  <br><br>
    <center>
        <div class="info">
            <strong class="title">Town / City Applications</strong><br>
        </div>
    <br><br>
    </center>
    <div class="info">
      <strong class="title">Does it abide by our regulations?</strong><br>
      Check if you town/city abides by our regulations, <a target="_blank" style="color: #86acff" href="https://thefake.world?t=12">https://thefake.world?t=12</a><br>
    </div>
    <br><br>
    <div class="info">
      <strong class="title">Are you the town owner?</strong><br>
      Are you (name that appears in top left) the owner of this town? If not, please have the owner submit this request</a><br>
    </div>
    <br><br>
    
    <br>
  <div class="info">
    <strong class="title">What is your IGN?</strong><br>
    What is your current in-game username?<br>
  </div>
  <center>
    <input class="main" id="ign" required><br>
  </center><br>
    <div class="info">
      <strong class="title">What is the name of your town/city?</strong><br>
      Let us know what it is called so we know what to name it if we accept it!<br>
    </div>
  <center>
    <input class="main" id="name" required><br>
  </center><br>
    <div class="info">
      <strong class="title">How many members are there?</strong><br>
      At the time of applying, how many active members are there in the town/city?<br><br>
    </div>
  <center>
    <input class="main" id="members" required><br>
  </center><br>
    <div class="info">
      <strong class="title">How long has it been in operation?</strong><br>
      Write a sentence or two on how long have you been building it for, How much work have you put in, have other members helped out, etc<br><br>
    </div>
  <center>
    <textarea class="main" id="time" required></textarea><br>
  </center><br>
    <div class="info">
      <strong class="title">Submitting</strong><br>
    Click the submit button<br>
    OR : Copy the text below and send it in the <div style="font-size: 100%; display: inline-block; color: #7289da; font-weight: 600;">#bot-commands</div> channel.<br>
    </div>
  <center>
    <form method="post" action="push_item.php">
        <input class="main syntaxinput" id="output" name="data" readonly>
        <input name="user" readonly style="display: none" id="userform">
        <input name="is_town" readonly style="display: none" value="town">
        <button class="copybtn" type="submit" id="copybtn">SUBMIT</button>
    </form>
  </center><br><br><br><br>
  <script>
    places = document.getElementById("places");
    places_border = document.getElementById("places-border");
    nodisplay = document.getElementById("nodisplay");
    function update() {
      var in_game_name = document.getElementById("ign").value;
      var town_name = document.getElementById("name").value;
      var members = document.getElementById("members").value;
      var operation = document.getElementById("time").value;
      var check = in_game_name + town_name + operation + members;
      var output = "-town apply " + in_game_name + "|" + town_name + "|" + members + "|" + operation;
      if ((check.includes("|")) || (check.includes("&"))) {
        document.getElementById("output").value = 'You may not use this character, "|"!';
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      } else {
        document.getElementById("too-long").innerHTML = "";
      }
      if (in_game_name.length <= 40) {
        document.getElementById("too-long").innerHTML = "";
      } else {
        document.getElementById("output").value = "IGN TOO LONG " + output.length + "/40 characters used!"
        document.getElementById("too-long").innerHTML = "input { border: 10px solid red; }";
        return
      }
      if (town_name.length <= 40) {
        document.getElementById("too-long").innerHTML = "";
      } else {
        document.getElementById("output").value = "TOWN NAME TOO LONG " + output.length + "/40 characters used!"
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
      console.log(output)
      if ((in_game_name != "") && (town_name != "") && (operation != "") && (members != "")) {
        if (!(check.includes("|"))) {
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
