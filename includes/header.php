<?php require_once __DIR__ . '/auth.php'; $user = current_user(); ?>
<header class="site-header">
  <div class="logo-box">
    <a href="index.php"><img src="images/logo.png" alt="TravelFlow Logo" width="100" height="50"></a>
    <h1>Travel Planner</h1>
  </div>
</header>
<nav class="menu">
  <a href="index.php" class="icon-home">Acasa</a>
  <a href="search_holiday.php">Search holiday</a>
  <?php if ($user): ?>
    <a href="manage_property.php" class="icon-prop">Properties</a>
    <?php if ($user['role'] === 'admin'): ?>
      <a href="admin_properties.php">Admin properties</a>
      <a href="moderate_reviews.php">Moderate reviews</a>
    <?php endif; ?>
    <a href="logout.php">Logout (<?= e($user['username']) ?>)</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register account</a>
  <?php endif; ?>
</nav>
