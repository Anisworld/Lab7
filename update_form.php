<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

include 'database.php';
include 'user.php';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve the matric value from the GET request
    $matric = $_GET['matric'];

    // Process the update using the matric value
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($matric);

    if (!$userDetails) {
        echo "User not found!";
        exit();
    }

    $db->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Update User</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: #f5f7fa;
                min-height: 100vh;
                padding: 20px;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            .update-container {
                max-width: 900px;
                margin: 0 auto;
            }
            
            .page-header {
                background: white;
                border-radius: 15px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                padding: 25px 30px;
                margin-bottom: 25px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .page-title {
                display: flex;
                align-items: center;
                gap: 15px;
                margin: 0;
            }
            
            .page-title i {
                font-size: 32px;
                color: #667eea;
            }
            
            .page-title h1 {
                margin: 0;
                color: #333;
                font-size: 28px;
                font-weight: 600;
            }
            
            .breadcrumb-custom {
                background: transparent;
                padding: 0;
                margin: 0;
                font-size: 14px;
            }
            
            .breadcrumb-custom a {
                color: #667eea;
                text-decoration: none;
            }
            
            .breadcrumb-custom a:hover {
                text-decoration: underline;
            }
            
            .form-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                padding: 40px;
            }
            
            .form-section-title {
                font-size: 20px;
                font-weight: 600;
                color: #333;
                margin-bottom: 25px;
                padding-bottom: 15px;
                border-bottom: 2px solid #f0f0f0;
            }
            
            .form-label {
                font-weight: 600;
                color: #555;
                margin-bottom: 8px;
            }
            
            .form-control:focus,
            .form-select:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            }
            
            .form-control:disabled {
                background-color: #f8f9fa;
                cursor: not-allowed;
            }
            
            .btn-group-custom {
                display: flex;
                gap: 15px;
                margin-top: 30px;
                padding-top: 30px;
                border-top: 2px solid #f0f0f0;
            }
            
            .btn-update {
                padding: 12px 30px;
                background: #4CAF50;
                border: none;
                color: white;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.3s ease;
            }
            
            .btn-update:hover {
                background: #45a049;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
            }
            
            .btn-cancel {
                padding: 12px 30px;
                background: #6c757d;
                color: white;
                text-decoration: none;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.3s ease;
                display: inline-block;
                border: none;
            }
            
            .btn-cancel:hover {
                background: #5a6268;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
                color: white;
            }
            
            .info-badge {
                display: inline-block;
                padding: 8px 16px;
                background: #e3f2fd;
                color: #1976d2;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
            }
            
            .field-icon {
                color: #667eea;
                margin-right: 8px;
            }
        </style>
    </head>
    <body>
        <div class="update-container">
            <!-- Page Header 
            <div class="page-header">
                <div class="page-title">
                    <i class="fas fa-user-edit"></i>
                    <div>
                        <h1>Update User Information</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-custom">
                                <li class="breadcrumb-item"><a href="read.php"><i class="fas fa-home me-1"></i>Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Update User</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="info-badge">
                    <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </div>
            </div>
            -->
            <!-- Form Card -->
            <div class="form-card">
                <div class="form-section-title">
                    <i class="fas fa-edit me-2"></i>Edit User Details
                </div>
                
                <form action="update.php" method="post">
                    <input type="hidden" name="matric" value="<?php echo htmlspecialchars($userDetails['matric']); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="matric_display" class="form-label">
                                <i class="fas fa-id-card field-icon"></i>Matric Number
                            </label>
                            <input type="text" class="form-control form-control-lg" id="matric_display" value="<?php echo htmlspecialchars($userDetails['matric']); ?>" >
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label for="role" class="form-label">
                                <i class="fas fa-user-tag field-icon"></i>Role
                            </label>
                            <select class="form-select form-select-lg" name="role" id="role" required>
                                <option value="">Please select a role</option>
                                <option value="lecturer" <?php echo $userDetails['role'] == 'lecturer' ? 'selected' : ''; ?>>Lecturer</option>
                                <option value="student" <?php echo $userDetails['role'] == 'student' ? 'selected' : ''; ?>>Student</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="name" class="form-label">
                                <i class="fas fa-user field-icon"></i>Full Name
                            </label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name" value="<?php echo htmlspecialchars($userDetails['name']); ?>" placeholder="Enter full name" required>
                        </div>
                    </div>
                    
                    <div class="btn-group-custom">
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                        <a href="read.php" class="btn btn-cancel">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}
?>