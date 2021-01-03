<footer class="page-footer font-small pt-4" style="background-color: rgba(0,0,0,0.2);">
  <div class="container container-fluid">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-4 col-xl-6 mt-md-0 mt-3">
        <h5 class="text-uppercase" style="color: #86acff">TheFakeWorld Bot</h5>
        <p style="color: #DDD">
          TheFakeWorld Bot is a highly customisable and modular discord bot with features such as giveaways, profiles, sticky roles, and a welcoming system.
          <?php if (isset($start_time)) { echo "<br><span style='color: #BBB'>Load Time: " . number_format(microtime(true) - $start_time, 2) . "s</span>"; } ?>
        </p>

      </div>
      <div class="col-md-12 col-sm-12 col-lg-6 col-xl-6 mb-md-0 mb-3 ml-auto text-right">
        <h5 class="text-uppercase" style="color: #86acff">Links</h5>
        <div class="row">
            <div class="col-6 col-sm-8 col-md-3 ml-md-auto"> 
                <ul class="list-unstyled">
                  <li>
                    <a href="/">Home</a>
                  </li>
                  <li>
                    <a href="/invite">Invite</a>
                  </li>
                  <li>
                    <a href="/discord">Discord</a>
                  </li>
                </ul>
            </div>
            <div class="col-6 col-sm-4 col-md-3 ml-md-auto" style="margin-left: 0!important;">
                <ul class="list-unstyled">
                  <li>
                    <a href="/plus">Support Us</a>
                  </li>
                  <li>
                    <a href="/privacy">Privacy Policy</a>
                  </li>
                  <li>
                    <a href="/docs">Documentation</a>
                  </li>
                </ul>
            </div>
        </div>
      </div>
    </div>
  </div>
</footer>