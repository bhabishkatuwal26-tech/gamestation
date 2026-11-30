<?php
  // CREATE: add a new game (admins only, POST only)
  require "init.php";
  require_admin();
  check_csrf();

  // Read and filter the values from the form
  [$g, $errors] = validate_game();
  if ($errors) {
      header("location: index.php?msg=invalid#manage");
      exit;
  }

  // Prepared statement stops SQL injection
  //
  $stmt = db()->prepare("INSERT INTO store_games(game_name, publisher, description, genre, platform, release_year, price)
                         VALUES(?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssid", $g["name"], $g["publisher"], $g["description"], $g["genre"], $g["platform"], $g["year"], $g["price"]);
  $stmt->execute();

  header("location: index.php?msg=added#shop");
?>
