<?php
require_once 'config/db.php';
$res = mysqli_query($conn, "SHOW TABLES");
echo "<h1>Database Tables:</h1><ul>";
while($row = mysqli_fetch_array($res)) {
    echo "<li>" . $row[0] . "</li>";
}
echo "</ul>";
?>
