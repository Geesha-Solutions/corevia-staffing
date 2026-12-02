<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed = ['home','about','services','healthcare','portfolio','jobs','contact'];
if(!in_array($page, $allowed)) $page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CoreVia Staffing | US Staffing Solutions</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
<!-- Page Loader -->
<div id="loader">
  <div class="loader-inner">
    <div class="loader-ring">
      <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <circle class="ring-track" cx="50" cy="50" r="42"/>
        <circle class="ring-fill" cx="50" cy="50" r="42"/>
      </svg>
      <div class="loader-logo-wrap">
        <span class="loader-logo">Core<em>Via</em></span>
      </div>
    </div>
    <div class="loader-label">Loading<span class="loader-dots"><span>.</span><span>.</span><span>.</span></span></div>
    <div class="loader-pct" id="loader-pct">0%</div>
  </div>
</div>

<?php include 'includes/header.php'; ?>
<main>
<?php include 'pages/' . $page . '.php'; ?>
</main>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
