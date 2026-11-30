<?php
  // HOME + READ: shows the shop front and every game
  //
  require "init.php";
  require_login();   // only logged-in customers and admins can see the store

  $games = db()->query("SELECT * FROM store_games ORDER BY genre, game_name")->fetch_all(MYSQLI_ASSOC);

  render("home.twig", ["games" => $games]);
?>
