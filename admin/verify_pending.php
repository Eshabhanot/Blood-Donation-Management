<?php
require_once '../config.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['donor_id'])) {
    $donor_id = (int)$_POST['donor_id'];
    $action = $_POST['action'];
    $admin_id = getCurrentAdminId();
    
    // Fetch donor details first (email, last donation)
    $donorStmt = $conn->prepare("SELECT email, last_donation_date FROM donors WHERE id = ?");
    $donorStmt->bind_param("i", $donor_id);
    $donorStmt->execute();
    $donorRes = $donorStmt->get_result();
    $donorRow = $donorRes->fetch_assoc();
    $donorStmt->close();

    $status = $action == 'verify' ? 'Verified' : 'Rejected';
    
    $stmt = $conn->prepare("UPDATE donors SET status = ?, verified_by = ?, verified_at = NOW() WHERE id = ?");
    $stmt->bind_param("sii", $status, $admin_id, $donor_id);
    
    if ($stmt->execute()) {
        // If verified and there is a matching user by email and a last donation date, create a donation record
        if ($status === 'Verified' && $donorRow && !empty($donorRow['email']) && !empty($donorRow['last_donation_date'])) {
            $userStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $userStmt->bind_param("s", $donorRow['email']);
            $userStmt->execute();
            $userRes = $userStmt->get_result();
            if ($user = $userRes->fetch_assoc()) {
                $userId = (int)$user['id'];
                // Avoid duplicate entry for same date if it already exists
                $dupStmt = $conn->prepare("SELECT id FROM donations WHERE user_id = ? AND donation_date = ? LIMIT 1");
                $dupStmt->bind_param("is", $userId, $donorRow['last_donation_date']);
                $dupStmt->execute();
                $dupRes = $dupStmt->get_result();
                if ($dupRes->num_rows === 0) {
                    $ins = $conn->prepare("INSERT INTO donations (user_id, amount, donation_date, method, recipient, notes, status) VALUES (?, NULL, ?, 'Blood Donation', 'Blood Bank', 'Auto-recorded from donor verification', 'Completed')");
                    $ins->bind_param("is", $userId, $donorRow['last_donation_date']);
                    $ins->execute();
                    $ins->close();
                }
                $dupStmt->close();
            }
            $userStmt->close();
        }

        $message = $action == 'verify' ? 'Donor verified successfully!' : 'Donor rejected.';
        $alert_type = $action == 'verify' ? 'success' : 'danger';
        $_SESSION['message'] = $message;
        $_SESSION['alert_type'] = $alert_type;
        header('Location: verify_pending.php');
        exit();
    }
    $stmt->close();
}

// Display message if exists
$message = '';
$alert_type = 'success';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $alert_type = $_SESSION['alert_type'];
    unset($_SESSION['message']);
    unset($_SESSION['alert_type']);
}

// Get pending donors
$query = "SELECT * FROM donors WHERE status = 'Pending' ORDER BY registered_at ASC";
$result = $conn->query($query);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Pending Donors - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .donor-detail-card {
            border-left: 4px solid #ffc107;
            margin-bottom: 20px;
        }
        .donor-detail-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body style="background: #f8f9fa;">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-check-double"></i> Verify Pending Donors
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="fas fa-clock"></i> Pending Donor Verifications
                    <span class="badge bg-dark ms-2"><?php echo $result->num_rows; ?></span>
                </h5>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($donor = $result->fetch_assoc()): ?>
            <div class="card donor-detail-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="mb-3">
                                <span class="badge bg-danger" style="font-size: 3rem; padding: 20px;">
                                    <?php echo htmlspecialchars($donor['blood_group']); ?>
                                </span>
                            </div>
                            <p><strong><?php echo htmlspecialchars($donor['full_name']); ?></strong></p>
                            <p class="text-muted">ID: <?php echo $donor['id']; ?></p>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3"><i class="fas fa-info-circle"></i> Personal Information</h6>
                            <div class="row mb-2">
                                <div class="col-sm-6">
                                    <i class="fas fa-phone text-primary"></i> 
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($donor['phone']); ?>
                                </div>
                                <div class="col-sm-6">
                                    <i class="fas fa-envelope text-primary"></i> 
                                    <strong>Email:</strong> <?php echo htmlspecialchars($donor['email']); ?>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-6">
                                    <i class="fas fa-birthday-cake text-success"></i> 
                                    <strong>DOB:</strong> <?php echo date('M d, Y', strtotime($donor['date_of_birth'])); ?>
                                    (Age: <?php 
                                        $dob = new DateTime($donor['date_of_birth']);
                                        $now = new DateTime();
                                        echo $now->diff($dob)->y; 
                                    ?>)
                                </div>
                                <div class="col-sm-6">
                                    <i class="fas fa-venus-mars text-info"></i> 
                                    <strong>Gender:</strong> <?php echo htmlspecialchars($donor['gender']); ?>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-map-marker-alt text-danger"></i> 
                                <strong>Address:</strong> <?php echo htmlspecialchars($donor['address']); ?>
                                <br> &nbsp; &nbsp; &nbsp; <?php echo htmlspecialchars($donor['city']); ?>, <?php echo htmlspecialchars($donor['state']); ?> - <?php echo htmlspecialchars($donor['pincode']); ?>
                            </div>
                            
                            <?php if ($donor['last_donation_date']): ?>
                            <div class="mb-2">
                                <i class="fas fa-calendar text-warning"></i> 
                                <strong>Last Donation:</strong> <?php echo date('M d, Y', strtotime($donor['last_donation_date'])); ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($donor['medical_history']): ?>
                            <div class="mb-2">
                                <i class="fas fa-file-medical text-secondary"></i> 
                                <strong>Medical History:</strong> <?php echo htmlspecialchars($donor['medical_history']); ?>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mb-2">
                                <i class="fas fa-clock text-warning"></i> 
                                <strong>Registered:</strong> <?php echo date('M d, Y H:i', strtotime($donor['registered_at'])); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <h6 class="text-muted mb-3"><i class="fas fa-cogs"></i> Actions</h6>
                            <form method="POST">
                                <input type="hidden" name="donor_id" value="<?php echo $donor['id']; ?>">
                                <button type="submit" name="action" value="verify" class="btn btn-success btn-lg w-100 mb-2">
                                    <i class="fas fa-check-circle"></i> Verify Donor
                                </button>
                                <button type="submit" name="action" value="reject" class="btn btn-danger btn-lg w-100" onclick="return confirm('Are you sure you want to reject this donor?');">
                                    <i class="fas fa-times-circle"></i> Reject Donor
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                    <h4>All Clear!</h4>
                    <p class="text-muted">There are no pending donor verifications at this time.</p>
                    <a href="dashboard.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

