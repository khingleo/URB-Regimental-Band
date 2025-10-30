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
    if (empty($instrument)) $errors[] = 'Instrument is required';
    if (empty($program)) $errors[] = 'Program is required';
    if ($year_of_completion < 2024 || $year_of_completion > 2030) $errors[] = 'Valid year of completion is required';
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
                $stmt = $pdo->prepare("INSERT INTO members (name, email, whatsapp, call_line, hall_hostel, instrument, other_instrument, program, year_of_completion, has_personal_instrument) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $whatsapp, $call_line, $hall_hostel, $instrument, $other_instrument, $program, $year_of_completion, $has_personal_instrument]);
                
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
                linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
            background-size: 400% 400%;
            background-attachment: fixed;
            animation: gradientShift 15s ease infinite;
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
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 215, 0, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 60% 60%, rgba(255, 165, 0, 0.15) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundFloat 20s ease-in-out infinite;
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
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="music" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12.5" cy="12.5" r="1.5" fill="rgba(255,255,255,0.2)"/><path d="M5,8 Q12.5,5 20,8 Q12.5,11 5,8" stroke="rgba(255,255,255,0.15)" stroke-width="0.8" fill="none"/><path d="M8,15 Q12.5,13 17,15" stroke="rgba(255,255,255,0.1)" stroke-width="0.5" fill="none"/><circle cx="12.5" cy="12.5" r="0.5" fill="rgba(255,255,255,0.3)"/></pattern></defs><rect width="100" height="100" fill="url(%23music)"/></svg>');
            z-index: -2;
            opacity: 0.4;
            animation: patternMove 30s linear infinite;
        }
        
        @keyframes patternMove {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(-25px) translateY(-25px); }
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
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
            font-size: 1.3rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 0.5rem;
        }
        
        .radio-label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .radio-label input[type="radio"] {
            width: auto;
            margin-right: 8px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            background: #229954;
            transform: translateY(-2px);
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
        
        .other-instrument {
            display: none;
        }
        
        @media (max-width: 768px) {
            .logo-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .band-logo {
                width: 100px;
                height: 100px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .social-media {
                flex-direction: column;
                align-items: center;
                gap: 0.8rem;
            }
            
            .social-btn {
                width: 200px;
                justify-content: center;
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
                    <p>Join our prestigious regimental band and showcase your musical talent</p>
                    
                    <!-- Social Media Follow Buttons -->
                    <div class="social-media">
                        <a href="https://www.instagram.com/umat_regimental_band" target="_blank" class="social-btn instagram">
                            <i class="fab fa-instagram"></i>
                            Follow on Instagram
                        </a>
                        <a href="https://wa.me/233536159894" target="_blank" class="social-btn whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            TEXT PRO TO ADD TO WHATSAPP GROUP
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
                    <h2><i class="fas fa-user"></i> Personal Information</h2>
                    
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>
                    

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="whatsapp">WhatsApp Number *</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="call_line">Call Line *</label>
                        <input type="tel" id="call_line" name="call_line" value="<?php echo htmlspecialchars($_POST['call_line'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="hall_hostel">Hall/Hostel *</label>
                        <input type="text" id="hall_hostel" name="hall_hostel" value="<?php echo htmlspecialchars($_POST['hall_hostel'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-section">
                    <h2><i class="fas fa-music"></i> Musical Information</h2>
                    
                    <div class="form-group">
                        <label for="instrument">Instrument of Play *</label>
                        <select id="instrument" name="instrument" required onchange="toggleOtherInstrument()">
                            <option value="">Select an instrument</option>
                            <option value="Trumpet" <?php echo ($_POST['instrument'] ?? '') === 'Trumpet' ? 'selected' : ''; ?>>Trumpet</option>
                            <option value="Trombone" <?php echo ($_POST['instrument'] ?? '') === 'Trombone' ? 'selected' : ''; ?>>Trombone</option>
                            <option value="Saxophone" <?php echo ($_POST['instrument'] ?? '') === 'Saxophone' ? 'selected' : ''; ?>>Saxophone</option>
                            <option value="Clarinet" <?php echo ($_POST['instrument'] ?? '') === 'Clarinet' ? 'selected' : ''; ?>>Clarinet</option>
                            <option value="Flute" <?php echo ($_POST['instrument'] ?? '') === 'Flute' ? 'selected' : ''; ?>>Flute</option>
                            <option value="Drums" <?php echo ($_POST['instrument'] ?? '') === 'Drums' ? 'selected' : ''; ?>>Drums</option>
                            <option value="Bass Drum" <?php echo ($_POST['instrument'] ?? '') === 'Bass Drum' ? 'selected' : ''; ?>>Bass Drum</option>
                            <option value="Snare Drum" <?php echo ($_POST['instrument'] ?? '') === 'Snare Drum' ? 'selected' : ''; ?>>Snare Drum</option>
                            <option value="Cymbals" <?php echo ($_POST['instrument'] ?? '') === 'Cymbals' ? 'selected' : ''; ?>>Cymbals</option>
                            <option value="French Horn" <?php echo ($_POST['instrument'] ?? '') === 'French Horn' ? 'selected' : ''; ?>>French Horn</option>
                            <option value="Tuba" <?php echo ($_POST['instrument'] ?? '') === 'Tuba' ? 'selected' : ''; ?>>Tuba</option>
                            <option value="Euphonium" <?php echo ($_POST['instrument'] ?? '') === 'Euphonium' ? 'selected' : ''; ?>>Euphonium</option>
                            <option value="Piccolo" <?php echo ($_POST['instrument'] ?? '') === 'Piccolo' ? 'selected' : ''; ?>>Piccolo</option>
                            <option value="Other" <?php echo ($_POST['instrument'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group other-instrument" id="other_instrument_group">
                        <label for="other_instrument">Specify Other Instrument</label>
                        <input type="text" id="other_instrument" name="other_instrument" value="<?php echo htmlspecialchars($_POST['other_instrument'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="program">Program of Study *</label>
                        <input type="text" id="program" name="program" value="<?php echo htmlspecialchars($_POST['program'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="year_of_completion">Year of Completion *</label>
                        <input type="number" id="year_of_completion" name="year_of_completion" min="2024" max="2030" value="<?php echo htmlspecialchars($_POST['year_of_completion'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Do you have a personal instrument? *</label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="has_personal_instrument" value="yes" <?php echo ($_POST['has_personal_instrument'] ?? '') === 'yes' ? 'checked' : ''; ?> required>
                                Yes
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="has_personal_instrument" value="no" <?php echo ($_POST['has_personal_instrument'] ?? '') === 'no' ? 'checked' : ''; ?> required>
                                No
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-user-plus"></i> Register for Band
                </button>
            </form>
        </div>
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
