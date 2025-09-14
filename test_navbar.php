<?php
// Include visitor tracking
include_once 'include_visitor_tracking.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Test Navbar - Vishwak Realty</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <!-- Test Content -->
  <div style="margin-top: 120px; padding: 50px;">
    <div class="container">
      <h1>Navbar Toggle Test</h1>
      <p>This page is to test if the navbar toggle button is working properly.</p>
      
      <div class="alert alert-info">
        <h4>Testing Instructions:</h4>
        <ol>
          <li>Make your browser window smaller (mobile view)</li>
          <li>Look for the hamburger menu (three lines) in the top right</li>
          <li>Click the hamburger menu</li>
          <li>The navigation menu should expand/collapse</li>
        </ol>
      </div>
      
      <div class="alert alert-success">
        <h4>Expected Behavior:</h4>
        <ul>
          <li>✅ Toggle button should be visible on mobile</li>
          <li>✅ Clicking toggle should show/hide menu</li>
          <li>✅ Menu items should be clickable</li>
          <li>✅ Menu should have proper styling</li>
        </ul>
      </div>
      
      <h3>Current Viewport Width: <span id="viewport-width"></span>px</h3>
      <p><strong>Bootstrap Breakpoints:</strong></p>
      <ul>
        <li>Extra small (&lt;576px): Mobile</li>
        <li>Small (≥576px): Mobile</li>
        <li>Medium (≥768px): Tablet</li>
        <li>Large (≥992px): Desktop</li>
        <li>Extra large (≥1200px): Large Desktop</li>
      </ul>
    </div>
  </div>

  <!-- Bootstrap JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="navbar_test.js"></script>
  
  <script>
    // Show current viewport width
    function updateViewportWidth() {
      document.getElementById('viewport-width').textContent = window.innerWidth;
    }
    
    window.addEventListener('resize', updateViewportWidth);
    updateViewportWidth();
    
    // Test if Bootstrap is loaded
    if (typeof bootstrap !== 'undefined') {
      console.log('✅ Bootstrap JavaScript loaded successfully');
    } else {
      console.log('❌ Bootstrap JavaScript not loaded');
    }
    
    // Test navbar toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
      const toggleButton = document.querySelector('.navbar-toggler');
      const navbarCollapse = document.querySelector('.navbar-collapse');
      
      if (toggleButton && navbarCollapse) {
        console.log('✅ Navbar toggle elements found');
        
        toggleButton.addEventListener('click', function() {
          console.log('🔄 Toggle button clicked');
        });
        
        navbarCollapse.addEventListener('show.bs.collapse', function() {
          console.log('📱 Navbar menu opening');
        });
        
        navbarCollapse.addEventListener('hide.bs.collapse', function() {
          console.log('📱 Navbar menu closing');
        });
      } else {
        console.log('❌ Navbar toggle elements not found');
      }
    });
  </script>
</body>
</html>
