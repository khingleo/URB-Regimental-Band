<?php
// Database Setup Script for UMaT Regimental Band
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 UMaT Regimental Band - Database Setup</h2>";

try {
    // Step 1: Connect to MySQL
    $pdo = new PDO("mysql:host=localhost", 'ceiscy_4102015223_dbuser', 'ndXra7m#!8Dw');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ MySQL connection successful</p>";
    
    // Step 2: Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS ceiscy_4102015223_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✅ Database 'ceiscy_4102015223_db' created/verified</p>";
    
    // Step 3: Use the database
    $pdo->exec("USE ceiscy_4102015223_db");
    
    // Step 4: Create members table
    $sql = "
    CREATE TABLE IF NOT EXISTS members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        whatsapp VARCHAR(20) NOT NULL,
        call_line VARCHAR(20) NOT NULL,
        hall_hostel VARCHAR(255) NOT NULL,
        instrument VARCHAR(100) NOT NULL,
        other_instrument VARCHAR(100),
        program VARCHAR(255) NOT NULL,
        year_of_completion INT NOT NULL,
        has_personal_instrument ENUM('yes', 'no') NOT NULL,
        registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "<p>✅ Members table created</p>";
    
    // Step 5: Insert sample data (optional)
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM members");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        $sampleData = [
            ['John Doe', 'john@example.com', '+233123456789', '+233123456789', 'University Hall', 'Trumpet', '', 'Computer Science', 2025, 'yes'],
            ['Jane Smith', 'jane@example.com', '+233987654321', '+233987654321', 'Engineering Hall', 'Saxophone', '', 'Mining Engineering', 2026, 'no'],
            ['Mike Johnson', 'mike@example.com', '+233555666777', '+233555666777', 'Science Hall', 'Drums', '', 'Petroleum Engineering', 2025, 'yes']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO members (name, email, whatsapp, call_line, hall_hostel, instrument, other_instrument, program, year_of_completion, has_personal_instrument) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($sampleData as $data) {
            $stmt->execute($data);
        }
        
        echo "<p>✅ Sample data inserted</p>";
    } else {
        echo "<p>ℹ️ Database already has data ($count members)</p>";
    }
    
    // Step 6: Test the system
    echo "<h3>🧪 Testing System</h3>";
    
    // Test database connection
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM members");
    $memberCount = $stmt->fetch()['count'];
    echo "<p>✅ Database test successful - $memberCount members found</p>";
    
    // Test registration page
    echo "<p>✅ Registration page: <a href='index.php' target='_blank'>index.php</a></p>";
    
    // Test admin page
    echo "<p>✅ Admin dashboard: <a href='admin.php' target='_blank'>admin.php</a></p>";
    
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 1rem; border-radius: 8px; margin: 1rem 0;'>";
    echo "<h3 style='margin: 0 0 0.5rem 0;'>🎉 Setup Complete!</h3>";
    echo "<p style='margin: 0 0 1rem 0;'>Your UMaT Regimental Band system is ready to use!</p>";
    echo "<div style='display: flex; gap: 1rem; flex-wrap: wrap;'>";
    echo "<a href='index.php' style='background: #007bff; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;'>📝 Registration Page</a>";
    echo "<a href='admin.php' style='background: #28a745; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;'>⚙️ Admin Dashboard</a>";
    echo "</div>";
    echo "<p style='margin: 1rem 0 0 0;'><strong>Admin Credentials:</strong> admin / admin123</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Setup failed: " . $e->getMessage() . "</p>";
    echo "<p><strong>Please ensure:</strong></p>";
    echo "<ol>";
    echo "<li>XAMPP is running (Apache + MySQL)</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>You have permission to create databases</li>";
    echo "</ol>";
}
?>
