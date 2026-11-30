<?php
  // SEARCH on several criteria at once (all combined with AND):
  // keywords + publisher + genre + platform + year + min price + max price.
  // The same page also answers AJAX live search: search-game.php?ajax=1&keywords=...
  require "init.php";
  require_login();   // only logged-in customers and admins can see the store

  // Input filtering
  $f = [
      "keywords"  => clean_text($_GET["keywords"] ?? "", 100),
      "publisher" => pick($_GET["publisher"] ?? "", $PUBLISHERS),
      "genre"     => pick($_GET["genre"] ?? "", $GENRES),
      "platform"  => pick($_GET["platform"] ?? "", $PLATFORMS),
      "year"      => filter_input(INPUT_GET, "year", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1970, "max_range" => 2100]]),
      "min_price" => filter_input(INPUT_GET, "min_price", FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0]]),
      "max_price" => filter_input(INPUT_GET, "max_price", FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0]]),
  ];
  foreach (["year", "min_price", "max_price"] as $k) {
      if ($f[$k] === false) $f[$k] = null;   // ignore invalid numbers
  }

  // Build the WHERE clause only from the filters the user filled in
  $where = [];
  $types = "";
  $params = [];

  if ($f["keywords"] !== "") {
      $where[] = "(game_name LIKE ? OR publisher LIKE ? OR description LIKE ? OR genre LIKE ? OR platform LIKE ?)";
      $like = "%" . $f["keywords"] . "%";
      $types .= "sssss";
      array_push($params, $like, $like, $like, $like, $like);
  }
  if ($f["publisher"] !== "")    { $where[] = "publisher = ?";    $types .= "s"; $params[] = $f["publisher"]; }
  if ($f["genre"] !== "")        { $where[] = "genre = ?";        $types .= "s"; $params[] = $f["genre"]; }
  if ($f["platform"] !== "")     { $where[] = "platform = ?";     $types .= "s"; $params[] = $f["platform"]; }
  if ($f["year"] !== null)       { $where[] = "release_year = ?"; $types .= "i"; $params[] = $f["year"]; }
  if ($f["min_price"] !== null)  { $where[] = "price >= ?";       $types .= "d"; $params[] = $f["min_price"]; }
  if ($f["max_price"] !== null)  { $where[] = "price <= ?";       $types .= "d"; $params[] = $f["max_price"]; }

  $games = null;
  if ($where) {
      $stmt = db()->prepare("SELECT * FROM store_games WHERE " . implode(" AND ", $where) . " ORDER BY game_name LIMIT 50");
      $stmt->bind_param($types, ...$params);
      $stmt->execute();
      $games = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  }

  // AJAX request: send JSON only
  if (isset($_GET["ajax"])) {
      header("Content-Type: application/json; charset=utf-8");
      echo json_encode($games ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
      exit;
  }

  render("search.twig", ["f" => $f, "games" => $games]);
?>
