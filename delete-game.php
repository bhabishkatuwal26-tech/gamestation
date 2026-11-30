<?php
  // DELETE: remove a game (admins only, POST only)
  //
  require "init.php";
  require_admin();
  check_csrf();

  // Input filtering: the id must be a whole number
  $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT) ?: 0;

  $stmt = db()->prepare("DELETE FROM store_games WHERE game_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  header("location: index.php?msg=deleted#shop");
?>
