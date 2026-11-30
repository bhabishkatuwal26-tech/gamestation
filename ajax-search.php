<?php
  // AJAX SEARCH: a single type-ahead box.
  //   ajax-search.php            -> shows the page
  //   ajax-search.php?ajax=1&q=  -> returns the top matches as JSON (used by the page)
  // Titles that START with the text are listed first, then any other match.
//
  require "init.php";
  require_login();   // only logged-in customers and admins can see the store

  if (isset($_GET["ajax"])) {
      $q = clean_text($_GET["q"] ?? "", 100);
      $games = [];

      if ($q !== "") {
          $like  = "%" . $q . "%";
          $start = $q . "%";
          // Prepared statement stops SQL injection
          $stmt = db()->prepare("SELECT game_id, game_name, publisher, genre, platform, release_year, price
                                 FROM store_games
                                 WHERE game_name LIKE ? OR publisher LIKE ? OR genre LIKE ? OR platform LIKE ?
                                 ORDER BY (game_name LIKE ?) DESC, game_name
                                 LIMIT 8");
          $stmt->bind_param("sssss", $like, $like, $like, $like, $start);
          $stmt->execute();
          $games = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
      }

      header("Content-Type: application/json; charset=utf-8");
      echo json_encode($games, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
      exit;
  }

  render("ajax-search.twig");
?>
