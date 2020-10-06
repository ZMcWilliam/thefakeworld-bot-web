<nav class="navbar navbar-expand-lg navbar-dark" style="background: #23272a">
  <a class="navbar-brand" href="/">
      <img src="/img/logo.png" height="30" class="d-inline-block align-top" alt="">
      TheFakeWorld Bot</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item <?php if ($nav_tab == "index") { echo "active"; } ?>">
        <a class="nav-link" href="/"><i class="fas fa-home"></i> Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "docs") { echo "active"; } ?>">
        <a class="nav-link" href="/docs" data-toggle="tooltip" data-placement="bottom" title="Coming Soon..."><i class="fas fa-book"></i> Docs</a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "leaderboard") { echo "active"; } ?>">
        <a class="nav-link" href="/leaderboard"><i class="fas fa-trophy"></i> Leaderboard</a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "invite") { echo "active"; } ?>">
        <a class="nav-link" href="/invite" target="_blank"><i class="fas fa-link"></i> Invite</a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "discord") { echo "active"; } ?>">
        <a class="nav-link" href="/discord" target="_blank"><i class="fab fa-discord"></i> Discord</a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "plus") { echo "active"; } ?>">
        <a class="nav-link" href="/plus"><i class="fab fa-patreon"></i> Plus</a>
      </li>
    </ul>
  </div>
</nav>
