<?php
  // READ one game, and UPDATE it (admins only)
  //
  require "init.php";
  require_login();   // only logged-in customers and admins can see the store

  // Input filtering: the id must be a whole number
  $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ?: 0;
  $errors = [];

  // UPDATE: admin submitted the edit form
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      require_admin();
      check_csrf();

      [$g, $errors] = validate_game();
      if (!$errors) {
          $stmt = db()->prepare("UPDATE store_games SET game_name = ?, publisher = ?, description = ?, genre = ?, platform = ?,
                                 release_year = ?, price = ? WHERE game_id = ?");
          $stmt->bind_param("sssssidi", $g["name"], $g["publisher"], $g["description"], $g["genre"], $g["platform"], $g["year"], $g["price"], $id);
          $stmt->execute();
          header("location: game-details.php?id=$id&msg=updated");
          exit;
      }
  }

  // Fetch the game
  $stmt = db()->prepare("SELECT * FROM store_games WHERE game_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $game = $stmt->get_result()->fetch_assoc();

  render("game.twig", ["game" => $game, "errors" => $errors]);
?>
