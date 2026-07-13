<?php
/**
 * Shared header for all PATIENT-facing pages.
 * Expects (optional) $pageTitle to be set before including.
 */
if (!isset($pageTitle)) { $pageTitle = 'Patient Feedback Form'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= clean($pageTitle) ?> | Apollo Healthcare Center</title>

<!-- Bootstrap 4.5.2 -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Noto+Sans+Tamil:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- Custom theme -->
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header sticky-top">
  <div class="container d-flex align-items-center justify-content-between flex-wrap py-4 px-4">
    <div class="d-flex align-items-center hospital-brand">
      <img src="assets/images/logo-placeholder.png" alt="Hospital Logo" class="hospital-logo mr-3" onerror="this.style.display='none'">
      <div>
        <div class="hospital-name">Apollo Healthcare Center</div>
        <div class="hospital-meta">123 Health Street, Perundurai, Tamil Nadu &bull; +91-98765-43210</div>
      </div>
    </div>
    <div class="lang-toggle">
      <div class="lang-toggle-container" id="langToggleBtn" onclick="toggleLanguage(); this.classList.toggle('ta-active')">
        <div class="lang-pill en-pill active">English</div>
        <div class="lang-pill ta-pill">தமிழ்</div>
      </div>
    </div>
  </div>
</header>

<main class="py-4">
