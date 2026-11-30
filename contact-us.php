<?php
  // CONTACT form (protected by CSRF token + captcha)
  require "init.php";
  require_login();   // only logged-in customers and admins can see the store

  $errors = [];
  $sent = null;

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      check_csrf();

      $name    = clean_text($_POST["name"] ?? "", 100);
      $email   = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
      $message = clean_text($_POST["message"] ?? "", 2000);

      if (!check_captcha()) $errors[] = "Wrong answer to the security question.";
      if ($name === "")     $errors[] = "Please enter your name.";
      if (!$email)          $errors[] = "Please enter a valid email address.";
      if ($message === "")  $errors[] = "Please enter a message.";

      if (!$errors) $sent = $name;
  }

  render("contact.twig", [
      "errors"  => $errors,
      "sent"    => $sent,
      "captcha" => new_captcha(),
  ]);
?>
