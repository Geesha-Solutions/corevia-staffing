<?php $current = isset($_GET['page']) ? $_GET['page'] : 'home'; ?>
<header id="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">Core<span>Via</span></a>
    <nav>
      <ul class="nav-links">
        <li><a href="index.php?page=home" class="<?= $current=='home'?'active':'' ?>">Home</a></li>
        <li><a href="index.php?page=about" class="<?= $current=='about'?'active':'' ?>">About</a></li>
        <li class="dropdown">
          <a href="index.php?page=services" class="<?= in_array($current,['services','healthcare','portfolio'])? 'active':'' ?>">Services <i class="fa fa-chevron-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="index.php?page=services"><i class="fa fa-briefcase"></i> All Services</a></li>
            <li><a href="index.php?page=healthcare"><i class="fa fa-heartbeat"></i> Healthcare</a></li>
            <li><a href="index.php?page=portfolio"><i class="fa fa-folder-open"></i> Portfolio</a></li>
          </ul>
        </li>
        <li><a href="index.php?page=jobs" class="<?= $current=='jobs'?'active':'' ?>">Jobs</a></li>
        <li><a href="index.php?page=contact" class="<?= $current=='contact'?'active':'' ?>">Contact</a></li>
      </ul>
    </nav>
    <a href="index.php?page=jobs" class="btn-nav">Apply Now</a>
    <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
  </div>
</header>
