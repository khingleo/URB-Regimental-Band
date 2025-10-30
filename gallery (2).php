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

// Create gallery table if it doesn't exist
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS gallery (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            file_size INT NOT NULL,
            upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch(PDOException $e) {
    // Table might already exist, continue
}

$message = '';
$messageType = '';

// Handle file upload
if ($_POST && isset($_FILES['photo'])) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($title)) {
        $message = 'Title is required';
        $messageType = 'error';
    } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Error uploading file';
        $messageType = 'error';
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['photo']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            $message = 'Only JPEG, PNG, GIF, and WebP images are allowed';
            $messageType = 'error';
        } else {
            $uploadDir = 'uploads/gallery/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $fileExtension;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $filepath)) {
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO gallery (title, description, filename, original_name, file_size) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $title,
                        $description,
                        $filename,
                        $_FILES['photo']['name'],
                        $_FILES['photo']['size']
                    ]);
                    
                    $message = 'Photo uploaded successfully!';
                    $messageType = 'success';
                } catch(PDOException $e) {
                    $message = 'Database error: ' . $e->getMessage();
                    $messageType = 'error';
                    unlink($filepath); // Delete uploaded file if DB insert fails
                }
            } else {
                $message = 'Failed to upload file';
                $messageType = 'error';
            }
        }
    }
}

// Get all photos
$photos = [];
try {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY upload_date DESC");
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $message = 'Error loading photos: ' . $e->getMessage();
    $messageType = 'error';
}

// Handle photo deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("SELECT filename FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $photo = $stmt->fetch();
        
        if ($photo) {
            $filepath = 'uploads/gallery/' . $photo['filename'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
            
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            
            $message = 'Photo deleted successfully!';
            $messageType = 'success';
        }
    } catch(PDOException $e) {
        $message = 'Error deleting photo: ' . $e->getMessage();
        $messageType = 'error';
    }
    
    // Refresh page to show updated list
    header('Location: gallery.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMaT Regimental Band - Photo Gallery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            margin-bottom: 2rem;
            color: white;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .band-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .header h1 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .header p {
            color: #e8e8e8;
            font-size: 1.1rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .nav {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .nav a.active {
            background: #e74c3c;
            color: white;
        }
        
        .upload-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }
        
        .upload-section h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .upload-btn {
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
        
        .upload-btn:hover {
            background: #229954;
            transform: translateY(-2px);
        }
        
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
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
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
        
        .photo-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            cursor: pointer;
        }
        
        .photo-info {
            padding: 1.5rem;
        }
        
        .photo-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .photo-description {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .photo-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: #999;
            margin-bottom: 1rem;
        }
        
        .photo-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        
        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
            margin-top: 5%;
        }
        
        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #bbb;
        }
        
        .no-photos {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .no-photos i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .band-logo {
                width: 80px;
                height: 80px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .nav {
                flex-direction: column;
                align-items: center;
            }
            
            .nav a {
                width: 200px;
                justify-content: center;
            }
            
            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .upload-section {
                padding: 1.5rem;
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
                    <p>Photo Gallery - Capture Our Musical Journey</p>
                </div>
            </div>
        </header>

        <nav class="nav">
            <a href="index.php">
                <i class="fas fa-user-plus"></i> Registration
            </a>
            <a href="gallery.php" class="active">
                <i class="fas fa-images"></i> Photo Gallery
            </a>
            <a href="admin.php">
                <i class="fas fa-tachometer-alt"></i> Admin Dashboard
            </a>
        </nav>

        <!-- Upload Section -->
        <div class="upload-section">
            <h2><i class="fas fa-cloud-upload-alt"></i> Upload New Photo</h2>
            
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Photo Title *</label>
                    <input type="text" id="title" name="title" required placeholder="Enter a descriptive title for your photo">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Describe the photo, event, or moment captured"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="photo">Select Photo *</label>
                    <input type="file" id="photo" name="photo" accept="image/*" required>
                    <small style="color: #666; font-size: 0.9rem;">Supported formats: JPEG, PNG, GIF, WebP (Max 10MB)</small>
                </div>
                
                <button type="submit" class="upload-btn">
                    <i class="fas fa-upload"></i> Upload Photo
                </button>
            </form>
        </div>

        <!-- Gallery Section -->
        <div class="gallery-section">
            <h2 style="color: white; text-align: center; margin-bottom: 2rem;">
                <i class="fas fa-camera"></i> Our Photo Gallery
            </h2>
            
            <?php if (empty($photos)): ?>
                <div class="no-photos">
                    <i class="fas fa-images"></i>
                    <h3>No photos yet</h3>
                    <p>Be the first to upload a photo and start our gallery!</p>
                </div>
            <?php else: ?>
                <div class="gallery-grid">
                    <?php foreach ($photos as $photo): ?>
                        <div class="photo-card">
                            <img src="uploads/gallery/<?php echo htmlspecialchars($photo['filename']); ?>" 
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                 class="photo-image"
                                 onclick="openModal(this)">
                            
                            <div class="photo-info">
                                <h3 class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></h3>
                                
                                <?php if ($photo['description']): ?>
                                    <p class="photo-description"><?php echo htmlspecialchars($photo['description']); ?></p>
                                <?php endif; ?>
                                
                                <div class="photo-meta">
                                    <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($photo['upload_date'])); ?></span>
                                    <span><i class="fas fa-file"></i> <?php echo round($photo['file_size'] / 1024, 1); ?> KB</span>
                                </div>
                                
                                <div class="photo-actions">
                                    <a href="uploads/gallery/<?php echo htmlspecialchars($photo['filename']); ?>" 
                                       target="_blank" class="btn btn-primary">
                                        <i class="fas fa-external-link-alt"></i> View Full Size
                                    </a>
                                    <a href="?delete=<?php echo $photo['id']; ?>" 
                                       class="btn btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this photo?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal for image preview -->
    <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        function openModal(img) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = "block";
            modalImg.src = img.src;
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = "none";
        }

        // Close modal when clicking outside the image
        window.onclick = function(event) {
            const modal = document.getElementById('imageModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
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
