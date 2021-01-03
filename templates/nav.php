<nav class="navbar navbar-expand-lg navbar-dark" style="background: #23272a; color: #FFF">
  <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  <i class="fas fa-bars"></i>
  </button>
  <a class="navbar-brand" href="/">
      <img src="/img/logo.png" height="30" class="d-inline-block align-top" alt="">
      TheFakeWorld Bot</a>

  <div class="collapse navbar-collapse justify-content-start" id="navbarNav">
    <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
      <li class="nav-item <?php if ($nav_tab == "index") { echo "active"; } ?>">
        <a class="nav-link" href="/"><i class="fas fa-home"></i> Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "dashboard") { echo "active"; } ?>">
        <a class="nav-link" href="/dashboard"><i class="fas fa-cog"></i> Manage</a>
      </li>
      <li class="nav-item <?php if ($nav_tab == "docs") { echo "active"; } ?>">
        <a class="nav-link" href="/docs"><i class="fas fa-book"></i> Docs</a>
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
    <div class="navbar-nav ml-auto">
      <?php if (isset($_SESSION["access_token"])) { ?>
      <li class="nav-item dropdown" id="navDropdown">
				<a href="#" class="nav-item dropdown-toggle" role="button" data-mdb-toggle="dropdown" aria-expanded="false">
          <img src="https://cdn.discordapp.com/avatars/<?php $extention = is_animated($_SESSION['user_avatar']); echo $_SESSION['user_id'] . "/" . $_SESSION['user_avatar'] . $extention; ?>" height="30" class="avatar" alt="Avatar"> 
          <?php echo $_SESSION['user']["username"]; ?>
        </a>
				<ul class="dropdown-menu dropdown-menu-end" style="background-color: #343a40; color: #FFFFFF; right: 0 !important;" aria-labelledby="navDropdown">
					<li><a href="/logout" class="nav-link dropdown-item" style="color: #FFFFFF"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
				</ul>
			</li>
      <?php
      } else {
      ?>
      <li class="nav-item">
        <a class="nav-link button_slide" href="/login">Login with Discord</a>
      </li>
      <?php
      }
      ?>
    </div>
  </div>
</nav>
