<?php
// Database configuration - update these values to match your setup
$host = 'localhost';
$username = 'root';
$password = 'password';
$database = 'tutelage_crm';

// Create connection
$connection = new mysqli($host, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h2>Create Password Resets Table</h2>";

// SQL to create table
$sql = "CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `user_type` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `email` (`email`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

if ($connection->query($sql)) {
    echo "<p style='color: green;'>✅ Table 'password_resets' created successfully!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating table: " . $connection->error . "</p>";
}

// Check if table exists and show structure
echo "<h3>Table Structure Check:</h3>";
$result = $connection->query("DESCRIBE password_resets");

if ($result) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Test table with sample data
echo "<h3>Test Insert:</h3>";
$testToken = bin2hex(random_bytes(32));
$expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

$insertSql = "INSERT INTO `password_resets` (`email`, `token`, `user_type`, `expires_at`, `used`) 
              VALUES ('test@example.com', '$testToken', 'counsellor', '$expiresAt', 0)";

if ($connection->query($insertSql)) {
    echo "<p style='color: green;'>✅ Test insert successful!</p>";
    echo "<p>Token: $testToken</p>";
} else {
    echo "<p style='color: red;'>❌ Insert failed: " . $connection->error . "</p>";
}

$connection->close();

echo "<h3>Manual SQL for phpMyAdmin:</h3>";
echo "<textarea style='width: 100%; height: 200px;'>";
echo $sql;
echo "</textarea>";

echo "<p><strong>Instructions:</strong></p>";
echo "<ol>";
echo "<li>Copy the SQL above</li>";
echo "<li>Go to phpMyAdmin</li>";
echo "<li>Select your database: $database</li>";
echo "<li>Go to SQL tab</li>";
echo "<li>Paste and execute the SQL</li>";
echo "</ol>";
?>
