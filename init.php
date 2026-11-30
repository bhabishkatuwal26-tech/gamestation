<?php
  // =====================================================================
  // init.php - loaded first by every page.
  // Loads db.php, then sets up security headers, sessions, CSRF, captcha,
  // input filtering and the Twig template engine - all in one place.
  // =====================================================================

  require_once __DIR__ . "/vendor/autoload.php";

  // ---------- Database connection (settings live in db.php) ----------
  require_once __DIR__ . "/db.php";

  // ---------- Security headers ----------
  $nonce = base64_encode(random_bytes(16));   // only OUR inline scripts/styles may run
  header_remove("X-Powered-By");
  header("X-Frame-Options: DENY");
  header("X-Content-Type-Options: nosniff");
  header("Referrer-Policy: same-origin");
  header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
  header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; "
       . "style-src 'self' 'nonce-$nonce' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
       . "img-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; "
       . "base-uri 'self'; object-src 'none'");

  // ---------- Sessions ----------
  ini_set("session.use_strict_mode", "1");
  session_set_cookie_params([
      "httponly" => true,
      "samesite" => "Lax",
      "secure"   => !empty($_SERVER["HTTPS"]),
  ]);
  session_start();

  // ---------- CSRF token: proves a form was sent from our own site ----------
  if (empty($_SESSION["csrf"])) {
      $_SESSION["csrf"] = bin2hex(random_bytes(32));
  }
  function check_csrf() {
      if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
          http_response_code(400);
          exit("Invalid request (security token missing or expired). Go back and try again.");
      }
  }

  // ---------- Login helpers ----------
  function is_admin() {
      return isset($_SESSION["admin"]);
  }
  function require_admin() {        // stops non-admins from using admin pages
      if (!is_admin()) {
          header("location: admin-login.php");
          exit;
      }
  }
  function is_logged_in() {         // a customer or an admin
      return is_admin() || isset($_SESSION["customer_id"]);
  }
  function require_login() {        // the store is only shown after logging in
      if (!is_logged_in()) {
          header("location: customer-login.php");
          exit;
      }
  }

  // ---------- Captcha: a maths question kept in the session ----------
  function new_captcha() {
      $a = random_int(1, 9);
      $b = random_int(1, 9);
      $_SESSION["captcha"] = $a + $b;
      return "$a + $b";
  }
  function check_captcha() {
      $answer = filter_input(INPUT_POST, "captcha", FILTER_VALIDATE_INT);
      $ok = isset($_SESSION["captcha"]) && $answer === $_SESSION["captcha"];
      unset($_SESSION["captcha"]);   // each question can only be used once
      return $ok;
  }

  // ---------- Allowed values (anything else is rejected) ----------
  $GENRES     = ["Action", "Adventure", "RPG", "Shooter", "Sports", "Racing", "Fighting", "Strategy"];
  $PLATFORMS  = ["PC", "PlayStation 5", "Xbox Series X", "Nintendo Switch", "Mobile"];
  $PUBLISHERS = ["Nintendo", "Sony", "Microsoft", "EA", "Activision", "Ubisoft", "Rockstar", "Capcom",
                 "Sega", "Mojang", "Bandai Namco", "Square Enix"];

  // Clean a text field: trim, strip HTML tags, limit length
  function clean_text($value, $max = 255) {
      return mb_substr(trim(strip_tags((string)$value)), 0, $max);
  }

  // Keep a value only if it is in the allowed list
  function pick($value, $allowed) {
      return in_array($value, $allowed, true) ? $value : "";
  }

  // Validate the add/edit game form. Returns [clean data, list of errors]
  function validate_game() {
      global $GENRES, $PLATFORMS, $PUBLISHERS;
      $data = [
          "name"        => clean_text($_POST["name"] ?? "", 150),
          "publisher"   => pick($_POST["publisher"] ?? "", $PUBLISHERS),
          "description" => clean_text($_POST["description"] ?? "", 2000),
          "genre"       => pick($_POST["genre"] ?? "", $GENRES),
          "platform"    => pick($_POST["platform"] ?? "", $PLATFORMS),
          "year"        => filter_input(INPUT_POST, "year", FILTER_VALIDATE_INT,
                               ["options" => ["min_range" => 1970, "max_range" => (int)date("Y") + 1]]),
          "price"       => filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT,
                               ["options" => ["min_range" => 0, "max_range" => 9999]]),
      ];
      $errors = [];
      if ($data["name"] === "")      $errors[] = "Game title is required.";
      if ($data["publisher"] === "") $errors[] = "Please choose a valid publisher.";
      if ($data["genre"] === "")     $errors[] = "Please choose a valid genre.";
      if ($data["platform"] === "")  $errors[] = "Please choose a valid platform.";
      if (!is_int($data["year"]))    $errors[] = "Year must be between 1970 and " . ((int)date("Y") + 1) . ".";
      if (!is_float($data["price"])) $errors[] = "Price must be a number between 0 and 9999.";
      return [$data, $errors];
  }

  // ---------- Twig template engine (auto-escapes all output) ----------
  $twig = new \Twig\Environment(
      new \Twig\Loader\FilesystemLoader(__DIR__ . "/templates"),
      ["autoescape" => "html"]
  );

  function render($template, $data = []) {
      global $twig, $nonce, $GENRES, $PLATFORMS, $PUBLISHERS;
      echo $twig->render($template, $data + [
          "current_page"  => basename($_SERVER["PHP_SELF"]),
          "is_admin"      => is_admin(),
          "admin_name"    => $_SESSION["admin"] ?? null,
          "customer_name" => $_SESSION["customer_name"] ?? null,
          "csrf"          => $_SESSION["csrf"],
          "nonce"         => $nonce,
          "genres"        => $GENRES,
          "platforms"     => $PLATFORMS,
          "publishers"    => $PUBLISHERS,
          "msg"           => $_GET["msg"] ?? "",
      ]);
  }
?>
