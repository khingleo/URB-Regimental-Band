<?php
// Database connection details
$host = 'localhost';
$dbname = 'ceiscy_4102015223_db';
$username = 'ceiscy_4102015223_dbuser';
$password = 'ndXra7m#!8Dw';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>Database Duplicate Check</h2>";
    
    // Check for duplicate emails
    $stmt = $pdo->query("SELECT email, COUNT(*) as count FROM members GROUP BY email HAVING COUNT(*) > 1");
    $duplicateEmails = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($duplicateEmails) > 0) {
        echo "<h3>Duplicate Emails Found:</h3>";
        foreach ($duplicateEmails as $dup) {
            echo "Email: " . htmlspecialchars($dup['email']) . " - Count: " . $dup['count'] . "<br>";
        }
    } else {
        echo "<p>✅ No duplicate emails found</p>";
    }
    
    // Check for duplicate names
    $stmt = $pdo->query("SELECT name, COUNT(*) as count FROM members GROUP BY name HAVING COUNT(*) > 1");
    $duplicateNames = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($duplicateNames) > 0) {
        echo "<h3>Duplicate Names Found:</h3>";
        foreach ($duplicateNames as $dup) {
            echo "Name: " . htmlspecialchars($dup['name']) . " - Count: " . $dup['count'] . "<br>";
        }
    } else {
        echo "<p>✅ No duplicate names found</p>";
    }
    
    // Show all members with their IDs
    echo "<h3>All Members (ID, Name, Email):</h3>";
    $stmt = $pdo->query("SELECT id, name, email FROM members ORDER BY id");
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    foreach ($members as $member) {
        echo "<tr>";
        echo "<td>" . $member['id'] . "</td>";
        echo "<td>" . htmlspecialchars($member['name']) . "</td>";
        echo "<td>" . htmlspecialchars($member['email']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
