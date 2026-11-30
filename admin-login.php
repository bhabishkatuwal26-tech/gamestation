<?php
  // ADMIN LOGIN: admins can add, edit and delete games
  //
  require "init.php";

  // Already logged in as admin? Go straight to the store
  if (is_admin() && $_SERVER["REQUEST_METHOD"] !== "POST") {
      header("location: index.php");
      exit;
  }

  $error = "";

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      check_csrf();
      $username = clean_text($_POST["username"] ?? "", 50);

      if (!check_captcha()) {
          $error = "Wrong answer to the security question.";
      } else {
          $stmt = db()->prepare("SELECT * FROM admins WHERE username = ?");
          $stmt->bind_param("s", $username);
          $stmt->execute();
          $admin = $stmt->get_result()->fetch_assoc();

          // Compare the password with the encrypted (hashed) one in the database
          if ($admin && password_verify($_POST["password"] ?? "", $admin["password"])) {
              session_regenerate_id(true);   // new session id after login
              unset($_SESSION["customer_id"], $_SESSION["customer_name"]);
              $_SESSION["admin"] = $admin["username"];
              header("location: index.php#manage");
              exit;
          }
          $error = "Wrong username or password.";
      }
  }

  render("admin-login.twig", [
      "error"   => $error,
      "captcha" => new_captcha(),
  ]);
?>
