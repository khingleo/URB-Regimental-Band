<?php
session_start();

// Database connection
$host = 'localhost';
$dbname = 'ceiscy_4102015223_db';
$username = 'ceiscy_4102015223_dbuser';
$password = 'ndXra7m#!8Dw';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle login
$loginError = '';
if (isset($_POST['login'])) {
    $admin_username = $_POST['username'] ?? '';
    $admin_password = $_POST['password'] ?? '';
    
    if ($admin_username === 'admin' && $admin_password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $loginError = 'Invalid username or password';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Check if logged in
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];

// Get members data and stats first
$members = [];
$stats = [
    'total' => 0,
    'with_instruments' => 0,
    'instruments' => [],
    'programs' => [],
    'halls' => []
];

if ($isLoggedIn) {
    try {
        // Get all members
        $stmt = $pdo->query("SELECT * FROM members ORDER BY registration_date DESC");
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate statistics
        $stats['total'] = count($members);
        $stats['with_instruments'] = count(array_filter($members, function($member) {
            return $member['has_personal_instrument'] === 'yes';
        }));
        
        // Get unique instruments
        $instruments = array_unique(array_column($members, 'instrument'));
        $stats['instruments'] = array_values($instruments);
        
        // Get unique programs
        $programs = array_unique(array_column($members, 'program'));
        $stats['programs'] = array_values($programs);
        
        // Get unique halls/hostels
        $halls = array_unique(array_column($members, 'hall_hostel'));
        $stats['halls'] = array_values($halls);
        
    } catch(PDOException $e) {
        $message = 'Failed to load members data: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Handle member deletion
if ($isLoggedIn && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // First check if the member exists
        $checkStmt = $pdo->prepare("SELECT id, name FROM members WHERE id = ?");
        $checkStmt->execute([$id]);
        $member = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($member) {
            // Delete the member
            $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
            $stmt->execute([$id]);
            
            // Check if deletion was successful
            if ($stmt->rowCount() > 0) {
                $message = 'Member "' . htmlspecialchars($member['name']) . '" deleted successfully';
                $messageType = 'success';
            } else {
                $message = 'No member was deleted (member may not exist)';
                $messageType = 'error';
            }
        } else {
            $message = 'Member not found';
            $messageType = 'error';
        }
        
        // Refresh the page to update the data
        header('Location: admin.php');
        exit;
    } catch(PDOException $e) {
        $message = 'Failed to delete member: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Handle export
if ($isLoggedIn && isset($_GET['export'])) {
    $exportType = $_GET['export'];
    
    if ($exportType === 'pdf') {
        // Export as HTML that can be printed to PDF
        header('Content-Type: text/html; charset=utf-8');
        
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>UMaT Regimental Band - Members Report</title>
            <style>
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                    .page-break { page-break-before: always; }
                }
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px; 
                    line-height: 1.4;
                }
                h1 { 
                    color: #2c3e50; 
                    text-align: center; 
                    margin-bottom: 30px; 
                    border-bottom: 3px solid #3498db;
                    padding-bottom: 10px;
                }
                h2 { 
                    color: #3498db; 
                    margin-top: 30px; 
                    margin-bottom: 15px; 
                    font-size: 18px;
                }
                table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-top: 20px; 
                    font-size: 12px;
                }
                th, td { 
                    border: 1px solid #ddd; 
                    padding: 6px; 
                    text-align: left; 
                }
                th { 
                    background-color: #3498db; 
                    color: white; 
                    font-weight: bold; 
                    font-size: 11px;
                }
                tr:nth-child(even) { 
                    background-color: #f8f9fa; 
                }
                .stats { 
                    background-color: #f8f9fa; 
                    padding: 15px; 
                    border-radius: 5px; 
                    margin-bottom: 20px; 
                    border-left: 4px solid #3498db;
                }
                .stats p { 
                    margin: 5px 0; 
                    font-size: 14px;
                }
                .print-btn {
                    background: #3498db;
                    color: white;
                    padding: 10px 20px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    margin: 20px 0;
                }
                .print-btn:hover {
                    background: #2980b9;
                }
            </style>
        </head>
        <body>
            <div class="no-print">
                <button class="print-btn" onclick="window.print()">🖨️ Print as PDF</button>
                <p><strong>Instructions:</strong> Click the "Print as PDF" button above, then select "Save as PDF" in the print dialog.</p>
            </div>
            
            <h1>UMaT Regimental Band - Members Report</h1>
            <p style="text-align: center; color: #666; font-size: 14px;">Generated on: ' . date('Y-m-d H:i:s') . '</p>
            
            <div class="stats">
                <h2>📊 Statistics</h2>
                <p><strong>Total Members:</strong> ' . $stats['total'] . '</p>
                <p><strong>Members with Personal Instruments:</strong> ' . $stats['with_instruments'] . '</p>
                <p><strong>Different Instruments:</strong> ' . count($stats['instruments']) . '</p>
                <p><strong>Programs of Study:</strong> ' . count($stats['programs']) . '</p>
            </div>
            
            <h2>👥 Members List</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>WhatsApp</th>
                        <th>Call Line</th>
                        <th>Hall/Hostel</th>
                        <th>Instrument</th>
                        <th>Program</th>
                        <th>Year</th>
                        <th>Has Instrument</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach ($members as $member) {
            echo '<tr>
                <td>' . htmlspecialchars($member['name']) . '</td>
                <td>' . htmlspecialchars($member['email']) . '</td>
                <td>' . htmlspecialchars($member['whatsapp']) . '</td>
                <td>' . htmlspecialchars($member['call_line']) . '</td>
                <td>' . htmlspecialchars($member['hall_hostel']) . '</td>
                <td>' . htmlspecialchars($member['instrument'] === 'Other' ? $member['other_instrument'] : $member['instrument']) . '</td>
                <td>' . htmlspecialchars($member['program']) . '</td>
                <td>' . htmlspecialchars($member['year_of_completion']) . '</td>
                <td>' . ($member['has_personal_instrument'] === 'yes' ? 'Yes' : 'No') . '</td>
                <td>' . date('M j, Y', strtotime($member['registration_date'])) . '</td>
            </tr>';
        }
        
        echo '</tbody>
            </table>
        </body>
        </html>';
        exit;
        
    } elseif ($exportType === 'excel') {
        // Export to Excel
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="umat_band_members_' . date('Y-m-d') . '.xls"');
        
        echo "<table border='1'>";
        echo "<tr><th colspan='8' style='background:#3498db;color:white;padding:10px;font-size:16px;'>UMaT Regimental Band - Members Report</th></tr>";
        echo "<tr><th colspan='8' style='background:#f8f9fa;padding:5px;'>Generated on: " . date('Y-m-d H:i:s') . "</th></tr>";
        echo "<tr><th colspan='8' style='background:#f8f9fa;padding:5px;'>Total Members: " . $stats['total'] . " | With Instruments: " . $stats['with_instruments'] . "</th></tr>";
        echo "<tr style='background:#2c3e50;color:white;'>";
        echo "<th>Name</th><th>Email</th><th>WhatsApp</th><th>Call Line</th><th>Hall/Hostel</th><th>Instrument</th><th>Program</th><th>Year</th><th>Has Instrument</th><th>Registered</th>";
        echo "</tr>";
        
        foreach ($members as $member) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($member['name']) . "</td>";
            echo "<td>" . htmlspecialchars($member['email']) . "</td>";
            echo "<td>" . htmlspecialchars($member['whatsapp']) . "</td>";
            echo "<td>" . htmlspecialchars($member['call_line']) . "</td>";
            echo "<td>" . htmlspecialchars($member['hall_hostel']) . "</td>";
            echo "<td>" . htmlspecialchars($member['instrument'] === 'Other' ? $member['other_instrument'] : $member['instrument']) . "</td>";
            echo "<td>" . htmlspecialchars($member['program']) . "</td>";
            echo "<td>" . htmlspecialchars($member['year_of_completion']) . "</td>";
            echo "<td>" . ($member['has_personal_instrument'] === 'yes' ? 'Yes' : 'No') . "</td>";
            echo "<td>" . date('M j, Y', strtotime($member['registration_date'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMaT Regimental Band - Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: 
                linear-gradient(135deg, #2d5016 0%, #3d5a1f 25%, #4a6b2a 50%, #5a7a3a 75%, #6b8a4a 100%);
            background-size: 400% 400%;
            background-attachment: fixed;
            animation: gradientShift 20s ease infinite;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(76, 175, 80, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(139, 195, 74, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 60% 60%, rgba(104, 159, 56, 0.06) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundFloat 25s ease-in-out infinite;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateX(0) translateY(0) scale(1); opacity: 0.8; }
            25% { transform: translateX(-20px) translateY(-10px) scale(1.05); opacity: 0.9; }
            50% { transform: translateX(10px) translateY(-20px) scale(0.95); opacity: 0.7; }
            75% { transform: translateX(-10px) translateY(10px) scale(1.02); opacity: 0.85; }
        }
        
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="camo" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse"><rect width="60" height="60" fill="%232d5016"/><ellipse cx="15" cy="15" rx="8" ry="5" fill="%233d5a1f" opacity="0.3"/><ellipse cx="45" cy="25" rx="6" ry="8" fill="%234a6b2a" opacity="0.2"/><ellipse cx="30" cy="45" rx="10" ry="6" fill="%235a7a3a" opacity="0.25"/><ellipse cx="50" cy="50" rx="7" ry="4" fill="%236b8a4a" opacity="0.2"/></pattern></defs><rect width="100" height="100" fill="url(%23camo)"/></svg>');
            z-index: -2;
            opacity: 0.15;
            animation: patternMove 40s linear infinite;
        }
        
        @keyframes patternMove {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(-25px) translateY(-25px); }
        }
        
        .footer {
            background: linear-gradient(135deg, rgba(45, 80, 22, 0.9) 0%, rgba(61, 90, 31, 0.9) 100%);
            color: white;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 3rem;
            border-radius: 15px 15px 0 0;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border-top: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer p {
            margin: 0.5rem 0;
            font-size: 0.95rem;
            opacity: 0.9;
        }
        
        .footer strong {
            color: #a8d5a8;
            font-weight: 600;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .band-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            text-align: center;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .login-header {
            margin-bottom: 2rem;
        }
        
        .login-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .login-header h2 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }
        
        .login-header p {
            color: #7f8c8d;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .login-btn {
            width: 100%;
            padding: 15px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-top: 1rem;
            border: 1px solid #f5c6cb;
        }
        
        .back-link {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: #2980b9;
            transform: translateX(-3px);
        }
        
        .dashboard {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.9);
            color: #2c3e50;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .nav a:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        
        .nav a.active {
            background: #e74c3c;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            font-size: 2rem;
            opacity: 0.8;
        }
        
        .stat-content h3 {
            font-size: 2rem;
            margin: 0;
            font-weight: 700;
        }
        
        .stat-content p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .members-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .members-table th {
            background: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .members-table td {
            padding: 12px;
            border-bottom: 1px solid #e1e8ed;
        }
        
        .members-table tr:hover {
            background: #f8f9fa;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .delete-btn:hover {
            background: #c0392b;
        }
        
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .no-members {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }
        
        .no-members i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .export-btn {
            background: #27ae60;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .export-btn.pdf {
            background: #e74c3c;
        }
        
        .export-btn.pdf:hover {
            background: #c0392b;
        }
        
        .export-btn.excel:hover {
            background: #229954;
        }
        
        .members-table tbody tr:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .members-table td {
            vertical-align: middle;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .delete-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }
        
        .delete-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
        }
        
        .delete-btn:disabled:hover {
            background: #95a5a6;
            transform: none;
        }
        
        #searchInput:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .search-container {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .search-input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 250px;
        }
        
        .member-count {
            color: #666;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .band-logo {
                width: 80px;
                height: 80px;
            }
            
            .header h1 {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
            }
            
            .header p {
                font-size: 1rem;
            }
            
            .nav {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .nav a {
                justify-content: center;
                padding: 12px;
                font-size: 0.9rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            .stat-content h3 {
                font-size: 1.8rem;
            }
            
            .stat-content p {
                font-size: 0.9rem;
            }
            
            .export-btn {
                padding: 10px 16px;
                font-size: 0.85rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .members-table {
                font-size: 0.8rem;
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .members-table thead,
            .members-table tbody,
            .members-table th,
            .members-table td,
            .members-table tr {
                display: block;
            }
            
            .members-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            .members-table tr {
                border: 1px solid #ccc;
                margin-bottom: 10px;
                padding: 10px;
                background: white;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            
            .members-table td {
                border: none;
                position: relative;
                padding: 8px 8px 8px 50%;
                white-space: normal;
                text-align: left;
            }
            
            .members-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #2c3e50;
            }
            
            .members-table td:last-child {
                text-align: center;
            }
            
            .members-table td:last-child:before {
                content: "Action";
            }
            
            .login-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .login-logo {
                width: 60px;
                height: 60px;
            }
            
            .login-header h2 {
                font-size: 1.5rem;
            }
            
            .form-group input {
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .login-btn {
                padding: 12px;
                font-size: 1rem;
            }
            
            .back-link {
                font-size: 0.9rem;
                padding: 8px 12px;
            }
            
            .message {
                padding: 1rem;
                margin: 1rem 0;
                font-size: 0.9rem;
            }
            
            .no-members {
                padding: 2rem 1rem;
            }
            
            .no-members i {
                font-size: 2rem;
            }
            
            .no-members h3 {
                font-size: 1.2rem;
            }
            
            .no-members p {
                font-size: 0.9rem;
            }
            
            .table-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .search-container {
                flex-direction: column;
                gap: 0.5rem;
                align-items: stretch;
            }
            
            .search-input {
                width: 100%;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .member-count {
                text-align: center;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.5rem;
            }
            
            .stat-content h3 {
                font-size: 1.5rem;
            }
            
            .members-table td {
                padding: 6px 6px 6px 50%;
                font-size: 0.75rem;
            }
            
            .delete-btn {
                padding: 6px 10px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo-container">
                <img src="Logo.png" alt="UMaT Regimental Band Logo" class="band-logo">
                <div>
                    <h1>UMaT REGIMENTAL BAND</h1>
                    <p>Admin Dashboard - Member Management</p>
                </div>
            </div>
        </header>

        <?php if (!$isLoggedIn): ?>
            <!-- Login Form -->
            <div class="login-container">
                <div class="login-header">
                    <img src="Logo.png" alt="UMaT Regimental Band Logo" class="login-logo">
                    <h2>Admin Access Required</h2>
                    <p>Please enter your admin credentials to continue</p>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="admin" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" name="login" class="login-btn">
                        <i class="fas fa-lock"></i> Access Dashboard
                    </button>
                    
                    <?php if ($loginError): ?>
                        <div class="error">
                            <i class="fas fa-exclamation-triangle"></i>
                            <?php echo htmlspecialchars($loginError); ?>
                        </div>
                    <?php endif; ?>
                </form>
                
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Registration
                </a>
            </div>
        <?php else: ?>
            <!-- Dashboard Content -->
            <div class="dashboard">
                <?php if (isset($message)): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <nav class="nav">
                    <a href="index.php">
                        <i class="fas fa-user-plus"></i> Registration
                    </a>
                    <a href="admin.php" class="active">
                        <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                    </a>
                    <a href="admin.php?logout=1">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>

                <!-- Export Buttons -->
                <div style="margin-bottom: 2rem; text-align: center;">
                    <h3><i class="fas fa-download"></i> Export Data</h3>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="?export=excel" class="export-btn excel">
                            <i class="fas fa-file-excel"></i> Export to Excel
                        </a>
                        <a href="?export=pdf" class="export-btn pdf">
                            <i class="fas fa-file-pdf"></i> Export to PDF
                        </a>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total']; ?></h3>
                            <p>Total Members</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['with_instruments']; ?></h3>
                            <p>With Personal Instruments</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-guitar"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo count($stats['instruments']); ?></h3>
                            <p>Different Instruments</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo count($stats['programs']); ?></h3>
                            <p>Programs of Study</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo count($stats['halls']); ?></h3>
                            <p>Halls/Hostels</p>
                        </div>
                    </div>
                </div>

                <!-- Members Table -->
                <div class="table-header">
                    <h2><i class="fas fa-list"></i> Registered Members</h2>
                    <div class="search-container">
                        <input type="text" id="searchInput" placeholder="Search members..." class="search-input">
                        <span id="memberCount" class="member-count"><?php echo count($members); ?> members</span>
                    </div>
                </div>
                
                <?php if (empty($members)): ?>
                    <div class="no-members">
                        <i class="fas fa-users"></i>
                        <h3>No members registered yet</h3>
                        <p>Members will appear here once they register</p>
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="members-table" id="membersTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>WhatsApp</th>
                                    <th>Call Line</th>
                                    <th>Hall/Hostel</th>
                                    <th>Date of Birth</th>
                                    <th>Instrument</th>
                                    <th>Program</th>
                                    <th>Year</th>
                                    <th>Has Instrument</th>
                                    <th>Registered</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td data-label="Name">
                                            <strong><?php echo htmlspecialchars($member['name']); ?></strong>
                                        </td>
                                        <td data-label="Email">
                                            <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" style="color: #3498db; text-decoration: none;">
                                                <?php echo htmlspecialchars($member['email']); ?>
                                            </a>
                                        </td>
                                        <td data-label="WhatsApp">
                                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $member['whatsapp']); ?>" target="_blank" style="color: #25D366; text-decoration: none;">
                                                <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($member['whatsapp']); ?>
                                            </a>
                                        </td>
                                        <td data-label="Call Line"><?php echo htmlspecialchars($member['call_line']); ?></td>
                                        <td data-label="Hall/Hostel">
                                            <span style="background: #f8f9fa; padding: 4px 8px; border-radius: 4px; font-size: 0.9rem;">
                                                <?php echo htmlspecialchars($member['hall_hostel']); ?>
                                            </span>
                                        </td>
                                        <td data-label="Date of Birth">
                                            <?php 
                                            if ($member['date_of_birth']) {
                                                echo date('M j, Y', strtotime($member['date_of_birth']));
                                            } else {
                                                echo '<span style="color: #999; font-style: italic;">Not specified</span>';
                                            }
                                            ?>
                                        </td>
                                        <td data-label="Instrument">
                                            <span style="background: #e8f5e8; padding: 4px 8px; border-radius: 4px; font-size: 0.9rem;">
                                                <?php echo htmlspecialchars($member['instrument'] === 'Other' ? $member['other_instrument'] : $member['instrument']); ?>
                                            </span>
                                        </td>
                                        <td data-label="Program"><?php echo htmlspecialchars($member['program']); ?></td>
                                        <td data-label="Year"><?php echo htmlspecialchars($member['year_of_completion']); ?></td>
                                        <td data-label="Has Instrument">
                                            <span style="background: <?php echo $member['has_personal_instrument'] === 'yes' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $member['has_personal_instrument'] === 'yes' ? '#155724' : '#721c24'; ?>; padding: 4px 8px; border-radius: 4px; font-size: 0.9rem;">
                                                <?php echo $member['has_personal_instrument'] === 'yes' ? 'Yes' : 'No'; ?>
                                            </span>
                                        </td>
                                        <td data-label="Registered"><?php echo date('M j, Y', strtotime($member['registration_date'])); ?></td>
                                        <td data-label="Action">
                                            <button class="delete-btn" onclick="deleteMember(<?php echo $member['id']; ?>, '<?php echo htmlspecialchars($member['name'], ENT_QUOTES); ?>')" title="Delete Member">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('membersTable');
            const rows = table.getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 1; i < rows.length; i++) { // Skip header row
                const row = rows[i];
                const text = row.textContent.toLowerCase();
                
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            }
            
            // Update member count
            document.getElementById('memberCount').textContent = visibleCount + ' members';
        });
        
        // Delete member function with confirmation
        function deleteMember(id, name) {
            if (confirm('Are you sure you want to delete "' + name + '"?\n\nThis action cannot be undone.')) {
                // Disable the button to prevent double-clicking
                const deleteBtn = event.target.closest('button');
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
                // Redirect to delete
                window.location.href = '?delete=' + id;
            }
        }
        
        // Auto-refresh page every 30 seconds to show new registrations
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 UMaT Regimental Band. All rights reserved.</p>
            <p>Created by <strong>Khing Leo</strong></p>
        </div>
    </footer>
</body>
</html>
