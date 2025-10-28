<?php
require 'connection.php';

echo "<h3>Connected Database:</h3>";
$res = $conn->query("SELECT DATABASE() AS dbname");
$row = $res->fetch_assoc();
echo "Database: <b>" . $row['dbname'] . "</b><br><br>";

echo "<h3>Users in this database:</h3>";
$result = $conn->query("SELECT id, username FROM users ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {
        echo $r['id'] . " - " . $r['username'] . "<br>";
    }
} else {
    echo "⚠️ No users found.";
}
?>
