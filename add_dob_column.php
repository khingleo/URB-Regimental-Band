<?php
// Database connection details
$host = 'localhost';
$dbname = 'ceiscy_4102015223_db';
$username = 'ceiscy_4102015223_dbuser';
$password = 'ndXra7m#!8Dw';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if column already exists
    $checkColumn = $pdo->query("SHOW COLUMNS FROM members LIKE 'date_of_birth'");
    if ($checkColumn->rowCount() > 0) {
        echo "Date of birth column already exists in the members table.";
    } else {
        // SQL to add the date_of_birth column
        $sql = "ALTER TABLE members ADD COLUMN date_of_birth DATE NULL AFTER hall_hostel;";
        $pdo->exec($sql);
        echo "Date of birth column added successfully to the members table.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
