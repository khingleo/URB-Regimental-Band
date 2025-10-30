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

// Handle form submission
$message = '';
$messageType = '';

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $call_line = trim($_POST['call_line'] ?? '');
    $hall_hostel = trim($_POST['hall_hostel'] ?? '');
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $instrument = trim($_POST['instrument'] ?? '');
    $other_instrument = trim($_POST['other_instrument'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $year_of_completion = intval($_POST['year_of_completion'] ?? 0);
    $has_personal_instrument = $_POST['has_personal_instrument'] ?? '';
    
    // Validation
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($whatsapp)) $errors[] = 'WhatsApp number is required';
    if (empty($call_line)) $errors[] = 'Call line is required';
    if (empty($hall_hostel)) $errors[] = 'Hall/Hostel is required';
    if (empty($date_of_birth)) $errors[] = 'Date of birth is required';
    if (empty($instrument)) $errors[] = 'Instrument is required';
    if (empty($program)) $errors[] = 'Program is required';
    if ($year_of_completion < 1000 || $year_of_completion > 9999) $errors[] = 'Valid year of completion is required';
    if (empty($has_personal_instrument)) $errors[] = 'Please specify if you have a personal instrument';
    
    
    if (empty($errors)) {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $message = 'Email already registered!';
                $messageType = 'error';
            } else {
                // Insert new member
            $stmt = $pdo->prepare("INSERT INTO members (name, email, whatsapp, call_line, hall_hostel, date_of_birth, instrument, other_instrument, program, year_of_completion, has_personal_instrument) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $whatsapp, $call_line, $hall_hostel, $date_of_birth, $instrument, $other_instrument, $program, $year_of_completion, $has_personal_instrument]);
                
                $message = 'Registration successful! Welcome to the regimental band.';
                $messageType = 'success';
                
                // Clear form
                $_POST = [];
            }
        } catch(PDOException $e) {
            $message = 'Registration failed: ' . $e->getMessage();
            $messageType = 'error';
            error_log("Registration error: " . $e->getMessage());
        }
    } else {
        $message = 'Please fix the following errors: ' . implode(', ', $errors);
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMaT Regimental Band Registration</title>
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
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
            padding: 3rem 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            margin-bottom: 3rem;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c, #4facfe);
            border-radius: 20px 20px 0 0;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .band-logo {
            width: 140px;
            height: 140px;
            object-fit: contain;
            border-radius: 50%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border: 4px solid rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            animation: logoFloat 3s ease-in-out infinite;
        }
        
        .band-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }
        
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 3rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #2c3e50, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .header .subtitle {
            color: #e74c3c;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }
        
        .social-media {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .social-btn.instagram {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            color: white;
        }
        
        .social-btn.whatsapp {
            background: #25D366;
            color: white;
        }
        
        .social-btn.tiktok {
            background: #000000;
            color: white;
        }
        
        .social-btn.gmail {
            background: #EA4335;
            color: white;
        }
        
        .social-btn.youtube {
            background: #FF0000;
            color: white;
        }
        
        .social-btn.snapchat {
            background: #FFFC00;
            color: #000000;
        }
        
        
        .form-container {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #27ae60, #2ecc71, #16a085, #1abc9c);
            border-radius: 20px 20px 0 0;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h2 {
            color: #2c3e50;
            margin-bottom: 2rem;
            padding: 1rem 0;
            border-bottom: 3px solid #3498db;
            font-size: 1.5rem;
            font-weight: 700;
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h2::before {
            content: '🎵';
            font-size: 1.2rem;
        }
        
        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
            position: relative;
            padding-left: 25px;
        }
        
        .form-group label::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #3498db;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 1);
        }
        
        .form-group input:hover,
        .form-group select:hover {
            border-color: #bdc3c7;
            transform: translateY(-1px);
        }
        
        .form-group input[type="date"] {
            position: relative;
            cursor: pointer;
        }
        
        .form-group input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0;
            color: transparent;
            cursor: pointer;
            height: auto;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: auto;
        }
        
        .form-group input[type="date"]::-webkit-datetime-edit {
            padding: 0;
        }
        
        .form-group input[type="date"]::-webkit-datetime-edit-fields-wrapper {
            padding: 0;
        }
        
        .form-group input[type="date"]::-webkit-datetime-edit-text {
            color: #666;
            padding: 0 1px;
        }
        
        .form-group input[type="date"]::-webkit-datetime-edit-month-field,
        .form-group input[type="date"]::-webkit-datetime-edit-day-field,
        .form-group input[type="date"]::-webkit-datetime-edit-year-field {
            color: #333;
        }
        
        
        .radio-group {
            display: flex;
            gap: 30px;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        
        .radio-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 12px 20px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            font-weight: 500;
            min-width: 120px;
            justify-content: center;
        }
        
        .radio-label:hover {
            border-color: #3498db;
            background: rgba(52, 152, 219, 0.1);
            transform: translateY(-2px);
        }
        
        .radio-label input[type="radio"] {
            width: auto;
            margin-right: 10px;
            transform: scale(1.2);
        }
        
        .radio-label input[type="radio"]:checked + span {
            color: #3498db;
            font-weight: 600;
        }
        
        .radio-label:has(input[type="radio"]:checked) {
            border-color: #3498db;
            background: rgba(52, 152, 219, 0.15);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px 30px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(39, 174, 96, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .message {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        
        .message.success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.success::before {
            background: #28a745;
        }
        
        .message.error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.error::before {
            background: #dc3545;
        }
        
        .other-instrument {
            display: none;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .form-row .form-group {
            margin-bottom: 0;
        }
        
        .required {
            color: #e74c3c;
        }
        
        .form-help {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-top: 0.5rem;
            font-style: italic;
        }
        
        .section-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #3498db, transparent);
            margin: 3rem 0;
            border: none;
        }
        
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-note {
            position: absolute;
            font-size: 2rem;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-note:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
        .floating-note:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
        .floating-note:nth-child(3) { bottom: 30%; left: 20%; animation-delay: 4s; }
        .floating-note:nth-child(4) { bottom: 20%; right: 10%; animation-delay: 1s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                padding: 2rem 1.5rem;
                margin-bottom: 2rem;
            }
            
            .header h1 {
                font-size: 2.2rem;
            }
            
            .band-logo {
                width: 100px;
                height: 100px;
            }
            
            .form-container {
                padding: 2rem 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-row .form-group {
                margin-bottom: 2rem;
            }
            
            .radio-group {
                flex-direction: column;
                gap: 15px;
            }
            
            .radio-label {
                min-width: auto;
                width: 100%;
            }
            
            .social-media {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .social-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .header p {
                font-size: 1rem;
            }
            
            .form-section h2 {
                font-size: 1.3rem;
            }
            
            .form-group input,
            .form-group select {
                padding: 12px 15px;
            }
            
            .submit-btn {
                padding: 15px 20px;
                font-size: 1rem;
            }
        }
        
    </style>
</head>
<body>
    <!-- Floating Musical Elements -->
    <div class="floating-elements">
        <div class="floating-note">🎵</div>
        <div class="floating-note">🎺</div>
        <div class="floating-note">🥁</div>
        <div class="floating-note">🎷</div>
    </div>
    
    <div class="container">
        <header class="header">
            <div class="logo-container">
                <img src="Logo.png" alt="UMaT Regimental Band Logo" class="band-logo">
                <div>
                    <div class="subtitle">University of Mines and Technology</div>
                    <h1>UMaT REGIMENTAL BAND</h1>
                    <p>Join our prestigious regimental band and showcase your musical talent</p>
                    
                    <!-- Social Media Follow Buttons -->
                    <div class="social-media">
                        <a href="https://www.instagram.com/umat_regimental_band" target="_blank" class="social-btn instagram">
                            <i class="fab fa-instagram"></i>
                            Follow on Instagram
                        </a>
                        <a href="https://wa.me/233536159894" target="_blank" class="social-btn whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            UMaT Regimental band
                            
                            
                        </a>
                        <a href="https://www.tiktok.com/@UMaT_Regimental_Band" target="_blank" class="social-btn tiktok">
                            <i class="fab fa-tiktok"></i>
                            Follow on TikTok
                        </a>
                        <a href="mailto:umatregimentalband@gmail.com" class="social-btn gmail">
                            <i class="fas fa-envelope"></i>
                            Email Us
                        </a>
                        <a href="https://www.youtube.com/@UMaTRegimentalBand" target="_blank" class="social-btn youtube">
                            <i class="fab fa-youtube"></i>
                            Subscribe on YouTube
                        </a>
                        <a href="https://www.snapchat.com/add/umat_regimental_band" target="_blank" class="social-btn snapchat">
                            <i class="fab fa-snapchat-ghost"></i>
                            Add on Snapchat
                        </a>
                    </div>
                </div>
            </div>
        </header>


        <div class="form-container">
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-section">
                    <h2>Personal Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                            <div class="form-help">Enter your full legal name</div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            <div class="form-help">We'll use this for important updates</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="whatsapp">WhatsApp Number <span class="required">*</span></label>
                            <input type="tel" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>" required>
                            <div class="form-help">Include country code (e.g., +233)</div>
                        </div>

                        <div class="form-group">
                            <label for="call_line">Call Line <span class="required">*</span></label>
                            <input type="tel" id="call_line" name="call_line" value="<?php echo htmlspecialchars($_POST['call_line'] ?? ''); ?>" required>
                            <div class="form-help">Alternative contact number</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="hall_hostel">Hall/Hostel <span class="required">*</span></label>
                        <input type="text" id="hall_hostel" name="hall_hostel" value="<?php echo htmlspecialchars($_POST['hall_hostel'] ?? ''); ?>" required>
                        <div class="form-help">Your current residence hall or hostel</div>
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth <span class="required">*</span></label>
                        <input type="date" id="date_of_birth" name="date_of_birth" 
                               max="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>" 
                               required>
                        <div class="form-help">Select your date of birth</div>
                    </div>

                </div>

                <hr class="section-divider">

                <div class="form-section">
                    <h2>Musical Information</h2>
                    
                    <div class="form-group">
                        <label for="instrument">Instrument of Play <span class="required">*</span></label>
                        <select id="instrument" name="instrument" required onchange="toggleOtherInstrument()">
                            <option value="">Select an instrument</option>
                            <option value="Trumpet" <?php echo ($_POST['instrument'] ?? '') === 'Trumpet' ? 'selected' : ''; ?>>🎺 Trumpet</option>
                            <option value="Trombone" <?php echo ($_POST['instrument'] ?? '') === 'Trombone' ? 'selected' : ''; ?>>🎺 Trombone</option>
                            <option value="Saxophone" <?php echo ($_POST['instrument'] ?? '') === 'Saxophone' ? 'selected' : ''; ?>>🎷 Saxophone</option>
                            <option value="Clarinet" <?php echo ($_POST['instrument'] ?? '') === 'Clarinet' ? 'selected' : ''; ?>>🎵 Clarinet</option>
                            <option value="Flute" <?php echo ($_POST['instrument'] ?? '') === 'Flute' ? 'selected' : ''; ?>>🎵 Flute</option>
                            <option value="Drums" <?php echo ($_POST['instrument'] ?? '') === 'Drums' ? 'selected' : ''; ?>>🥁 Drums</option>
                            <option value="Bass Drum" <?php echo ($_POST['instrument'] ?? '') === 'Bass Drum' ? 'selected' : ''; ?>>🥁 Bass Drum</option>
                            <option value="Snare Drum" <?php echo ($_POST['instrument'] ?? '') === 'Snare Drum' ? 'selected' : ''; ?>>🥁 Snare Drum</option>
                            <option value="Cymbals" <?php echo ($_POST['instrument'] ?? '') === 'Cymbals' ? 'selected' : ''; ?>>🥁 Cymbals</option>
                            <option value="French Horn" <?php echo ($_POST['instrument'] ?? '') === 'French Horn' ? 'selected' : ''; ?>>🎺 French Horn</option>
                            <option value="Tuba" <?php echo ($_POST['instrument'] ?? '') === 'Tuba' ? 'selected' : ''; ?>>🎺 Tuba</option>
                            <option value="Euphonium" <?php echo ($_POST['instrument'] ?? '') === 'Euphonium' ? 'selected' : ''; ?>>🎺 Euphonium</option>
                            <option value="Piccolo" <?php echo ($_POST['instrument'] ?? '') === 'Piccolo' ? 'selected' : ''; ?>>🎵 Piccolo</option>
                            <option value="Other" <?php echo ($_POST['instrument'] ?? '') === 'Other' ? 'selected' : ''; ?>>🎼 Other</option>
                        </select>
                        <div class="form-help">Choose your primary instrument</div>
                    </div>

                    <div class="form-group other-instrument" id="other_instrument_group">
                        <label for="other_instrument">Specify Other Instrument</label>
                        <input type="text" id="other_instrument" name="other_instrument" value="<?php echo htmlspecialchars($_POST['other_instrument'] ?? ''); ?>">
                        <div class="form-help">Please specify your instrument if not listed above</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="program">Program of Study <span class="required">*</span></label>
                            <input type="text" id="program" name="program" value="<?php echo htmlspecialchars($_POST['program'] ?? ''); ?>" required>
                            <div class="form-help">Your current academic program</div>
                        </div>

                        <div class="form-group">
                            <label for="year_of_completion">Year of Completion <span class="required">*</span></label>
                            <input type="number" id="year_of_completion" name="year_of_completion" 
                                   value="<?php echo htmlspecialchars($_POST['year_of_completion'] ?? ''); ?>" 
                                   required>
                            <div class="form-help">Enter your year of completion (any 4-digit year)</div>
                        </div>
                        
                    </div>

                    <div class="form-group">
                        <label>Do you have a personal instrument? <span class="required">*</span></label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="has_personal_instrument" value="yes" <?php echo ($_POST['has_personal_instrument'] ?? '') === 'yes' ? 'checked' : ''; ?> required>
                                <span>✅ Yes</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="has_personal_instrument" value="no" <?php echo ($_POST['has_personal_instrument'] ?? '') === 'no' ? 'checked' : ''; ?> required>
                                <span>❌ No</span>
                            </label>
                        </div>
                        <div class="form-help">This helps us plan instrument allocation</div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    🎵 Join the Band 🎵
                </button>
            </form>
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <p>&copy; 2025 UMaT Regimental Band. All rights reserved.</p>
                <p>Created by <strong>Khing Leo</strong></p>
            </div>
        </footer>
    </div>

    <script>
        function toggleOtherInstrument() {
            const instrument = document.getElementById('instrument').value;
            const otherGroup = document.getElementById('other_instrument_group');
            
            if (instrument === 'Other') {
                otherGroup.style.display = 'block';
                document.getElementById('other_instrument').required = true;
            } else {
                otherGroup.style.display = 'none';
                document.getElementById('other_instrument').required = false;
                document.getElementById('other_instrument').value = '';
            }
        }
        
        
        // Initialize on page load
        toggleOtherInstrument();
        
    </script>
</body>
</html>
