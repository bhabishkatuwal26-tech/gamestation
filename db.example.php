<?php
  // =====================================================================
  // db.example.php - copy this file to db.php and fill in your own
  // MySQL details. db.php is in .gitignore so the password is never committed.
  // Tables are created by database.sql (import it once in phpMyAdmin).
  // =====================================================================

  // ---------- Database settings (tables are created by database.sql) ----------
  const DB_HOST = "mi-linux.wlv.ac.uk";
  const DB_USER = "2554612";
  const DB_PASS = "your-mysql-password";
  const DB_NAME = "db2554612";

  // Connect only when a page actually needs the database
  function db() {
      static $mysqli = null;
      if ($mysqli === null) {
          try {
              $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
          } catch (mysqli_sql_exception $e) {
              die("<p>Failed to connect to MySQL: " . htmlspecialchars($e->getMessage()) . "</p>");
          }
          $mysqli->set_charset("utf8mb4");
      }
      return $mysqli;
  }
?>
