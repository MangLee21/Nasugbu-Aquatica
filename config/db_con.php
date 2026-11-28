<?php
  $hostname = 'localhost';
  $username = 'root';
  $password = '';
  $db_name = 'nasugbu_aquatica';

  $conn = new mysqli($hostname, $username, $password, $db_name);

  if ($conn->connect_error) {
    if (isset($_SERVER['SCRIPT_FILENAME']) && basename($_SERVER['SCRIPT_FILENAME']) === 'db_con.php') {
      die("<div style='font-family:sans-serif;padding:20px;color:#dc2626;'><h3>Database Connection Failed</h3><p>" . htmlspecialchars($conn->connect_error) . "</p></div>");
    }
    die("Error connection " . $conn->connect_error);
  }

  $conn->set_charset("utf8mb4");

  // If accessed directly in browser, show friendly success status (HTTP 200)
  if (isset($_SERVER['SCRIPT_FILENAME']) && basename($_SERVER['SCRIPT_FILENAME']) === 'db_con.php') {
    echo "<div style='font-family:sans-serif;padding:24px;max-width:520px;margin:50px auto;border-radius:14px;background:#e7f4ea;border:1px solid #bcdfc6;color:#1e7a3c;text-align:center;box-shadow:0 8px 24px rgba(0,0,0,0.06);'>";
    echo "<h2 style='margin:0 0 10px;font-size:24px;'>&#10004; Database Connected!</h2>";
    echo "<p style='margin:0;font-size:16px;'>Successfully connected to MySQL database: <b>" . htmlspecialchars($db_name) . "</b></p>";
    echo "</div>";
  }
?>