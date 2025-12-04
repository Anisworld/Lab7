<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

include 'database.php';
include 'user.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$result = $user->getUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f7fa;
            min-height: 100vh;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }
        .welcome-text {
            font-size: 28px;
            font-weight: 600;
            color: #333;
        }
        .welcome-text .username {
            color: #667eea;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .role-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .role-lecturer {
            background: #e3f2fd;
            color: #1976d2;
        }
        .role-student {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        .btn-logout {
            padding: 10px 20px;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-logout:hover {
            background: #ff5252;
            transform: translateY(-2px);
            color: white;
        }
        .btn-register {
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-register:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
            color: white;
        }
        .table {
            margin-top: 20px;
        }
        .table thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            padding: 15px;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .btn-action {
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            display: inline-block;
            cursor: pointer;
        }
        .btn-update {
            background: #4CAF50;
            color: white;
        }
        .btn-update:hover {
            background: #45a049;
            transform: translateY(-2px);
            color: white;
        }
        .btn-delete {
            background: #ff4444;
            color: white;
        }
        .btn-delete:hover {
            background: #ff2222;
            transform: translateY(-2px);
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #888;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .table-role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }
        /*  Modal style */
        .modal-content {
            border-radius: 20px;
            border: none;
            padding: 30px 20px;
            text-align: center;
        }
        .modal-header {
            border: none;
            padding: 0;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
        }
        .modal-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
        }
        .modal-body {
            padding: 0 20px 30px;
            font-size: 15px;
            color: #666;
        }
        .warning-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 4px solid #333;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            font-weight: bold;
            color: #333;
        }
        .user-name-highlight {
            font-weight: 600;
            color: #333;
        }
        .modal-footer {
            border: none;
            padding: 0;
            justify-content: center;
            gap: 15px;
        }
        .btn-modal {
            padding: 12px 40px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            min-width: 120px;
        }
        .btn-modal-back {
            background: #5a6fd8;
            color: white;
        }
        .btn-modal-back:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        .btn-modal-delete {
            background: #ff4444;
            color: white;
            text-decoration: none;
        }
        .btn-modal-delete:hover {
            background: #ff4444;
            transform: translateY(-2px);
        }
        .btn-close {
            position: absolute;
            top: -10px;
            right: -5px;
            opacity: 0.5;
        }
        .btn-close:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <?php if (isset($_SESSION['login_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['login_success']);
                    unset($_SESSION['login_success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['delete_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['delete_success']);
                    unset($_SESSION['delete_success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['update_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['update_success']);
                    unset($_SESSION['update_success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['delete_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['delete_error']);
                    unset($_SESSION['delete_error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['update_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['update_error']);
                    unset($_SESSION['update_error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="header">
            <div class="welcome-text">
                Welcome, <span class="username"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            </div>
            <div class="user-info">
                <span class="role-badge role-<?php echo htmlspecialchars($_SESSION['user_role']); ?>">
                    <?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?>
                </span>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
        <div class="mb-4">
            <a href="register_form.php" class="btn-register">
                <i class="fas fa-user-plus me-2"></i>Register New User
            </a>
        </div>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th></i>Matric</th>
                            <th></i>Name</th>
                            <th></i>Role</th>
                            <th></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row["matric"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                <td>
                                    <span class="table-role-badge role-<?php echo htmlspecialchars($row["role"]); ?>">
                                        <?php echo htmlspecialchars(ucfirst($row["role"])); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="update_form.php?matric=<?php echo urlencode($row["matric"]); ?>" 
                                       class="btn-action btn-update me-2">
                                        <i class="fas fa-edit me-1"></i>Update
                                    </a>
                                    <button type="button" class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-matric="<?php echo htmlspecialchars($row["matric"]); ?>" data-name="<?php echo htmlspecialchars($row["name"]); ?>">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h3>No Users Found</h3>
                <p>Start by registering a new user</p>
            </div>
        <?php endif; ?>
        <?php $db->close(); ?>
    </div>
    <!--  Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="warning-icon">!</div>
                </div>
                <h5 class="modal-title mb-3">Are you sure?</h5>
                <div class="modal-body">
                    <p class="mb-0">Did you confirm to delete user <span class="user-name-highlight" id="userToDelete"></span>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-back" data-bs-dismiss="modal">
                        Back
                    </button>
                    <a href="#" id="confirmDeleteBtn" class="btn-modal btn-modal-delete">
                        Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Delete Modal Script -->
    <script>
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const matric = button.getAttribute('data-matric');
            const name = button.getAttribute('data-name');
            
            const userToDelete = deleteModal.querySelector('#userToDelete');
            const confirmDeleteBtn = deleteModal.querySelector('#confirmDeleteBtn');
            
            userToDelete.textContent = name;
            confirmDeleteBtn.href = 'delete.php?matric=' + encodeURIComponent(matric);
        });
    </script>
</body>
</html>