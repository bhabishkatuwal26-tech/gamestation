<?php
  // CUSTOMER LOGIN: customers can log in or create an account
  require "init.php";

  // Already logged in? Go straight to the store
  if (is_logged_in() && $_SERVER["REQUEST_METHOD"] !== "POST") {
      header("location: index.php");
      exit;
  }

  $error = "";
  $success = "";

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      check_csrf();

      // Input filtering
      $email    = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
      $password = $_POST["password"] ?? "";
      $action   = $_POST["action"] ?? "";

      if (!check_captcha()) {
          $error = "Wrong answer to the security question.";
      } elseif (!$email) {
          $error = "Please enter a valid email address.";

      } elseif ($action === "register") {
          $name = clean_text($_POST["name"] ?? "", 100);
          if ($name === "" || strlen($password) < 6) {
              $error = "Please enter your name and a password of at least 6 characters.";
          } else {
              // Passwords are stored encrypted (hashed), never as plain text
              $hash = password_hash($password, PASSWORD_DEFAULT);
              $stmt = db()->prepare("INSERT INTO customers(name, email, password) VALUES(?, ?, ?)");
              $stmt->bind_param("sss", $name, $email, $hash);
              try {
                  $stmt->execute();
                  $success = "Account created - you can now log in.";
              } catch (mysqli_sql_exception $e) {
                  $error = "That email is already registered.";
              }
          }

      } else {
          $stmt = db()->prepare("SELECT * FROM customers WHERE email = ?");
          $stmt->bind_param("s", $email);
          $stmt->execute();
          $customer = $stmt->get_result()->fetch_assoc();

          if ($customer && password_verify($password, $customer["password"])) {
              session_regenerate_id(true);   // new session id after login
              unset($_SESSION["admin"]);
              $_SESSION["customer_id"]   = $customer["customer_id"];
              $_SESSION["customer_name"] = $customer["name"];
              header("location: index.php");
              exit;
          }
          $error = "Wrong email or password.";
      }
  }

  render("customer-login.twig", [
      "error"   => $error,
      "success" => $success,
      "captcha" => new_captcha(),
  ]);
?>
