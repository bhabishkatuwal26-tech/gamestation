<?php
  // LOGOUT: admin or customer. POST only (with the CSRF token),
  // so another website can't log you out with a link.
  //
  require "init.php";

  if ($_SERVER["REQUEST_METHOD"] !== "POST") {
      header("location: index.php");
      exit;
  }
  check_csrf();

  $_SESSION = [];
  session_destroy();
  header("location: customer-login.php");   // back to the start page
?>
