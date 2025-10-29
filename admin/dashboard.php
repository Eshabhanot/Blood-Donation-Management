<?php
require_once '../config.php';
requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_donors,
    SUM(CASE WHEN status = 'Verified' THEN 1 ELSE 0 END) as verified_donors,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_donors,
    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected_donors
    FROM donors";

$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get donor statistics by blood group
$blood_group_stats = "SELECT blood_group, COUNT(*) as count FROM donors WHERE status = 'Verified' GROUP BY blood_group";
$bg_result = $conn->query($blood_group_stats);
$blood_groups = array();
while ($row = $bg_result->fetch_assoc()) {
    $blood_groups[] = $row;
}

// Get recent donors
$recent_query = "SELECT d.*, a.username as verified_by_username 
                 FROM donors d 
                 LEFT JOIN admins a ON d.verified_by = a.id 
                 ORDER BY d.registered_at DESC 
                 LIMIT 10";
$recent_result = $conn->query($recent_query);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stats-card {
            border-left: 4px solid;
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-1 { border-color: #0d6efd; }
        .stats-2 { border-color: #198754; }
        .stats-3 { border-color: #ffc107; }
        .stats-4 { border-color: #dc3545; }
    </style>
</head>
<body style="background: #f8f9fa;">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Home</a>
                <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid my-5">
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stats-card stats-1 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Total Donors</h6>
                                <h2><?php echo $stats['total_donors']; ?></h2>
                            </div>
                            <i class="fas fa-users fa-3x text-primary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card stats-2 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Verified</h6>
                                <h2><?php echo $stats['verified_donors']; ?></h2>
                            </div>
                            <i class="fas fa-check-circle fa-3x text-success opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card stats-3 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Pending</h6>
                                <h2><?php echo $stats['pending_donors']; ?></h2>
                            </div>
                            <i class="fas fa-clock fa-3x text-warning opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card stats-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Rejected</h6>
                                <h2><?php echo $stats['rejected_donors']; ?></h2>
                            </div>
                            <i class="fas fa-times-circle fa-3x text-danger opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="manage_donors.php" class="btn btn-primary me-2">
                            <i class="fas fa-list"></i> Manage All Donors
                        </a>
                        <a href="verify_pending.php" class="btn btn-warning me-2">
                            <i class="fas fa-check-double"></i> Verify Pending Donors
                        </a>
                        <a href="../search_donor.php" class="btn btn-info">
                            <i class="fas fa-search"></i> Search Donors
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Blood Group Distribution -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Blood Group Distribution (Verified)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($blood_groups) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Blood Group</th>
                                            <th>Count</th>
                                            <th>Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $max_count = 0;
                                        foreach ($blood_groups as $bg) {
                                            if ($bg['count'] > $max_count) $max_count = $bg['count'];
                                        }
                                        foreach ($blood_groups as $bg): 
                                            $percentage = ($max_count > 0) ? ($bg['count'] / $max_count) * 100 : 0;
                                        ?>
                                        <tr>
                                            <td><strong class="text-danger"><?php echo $bg['blood_group']; ?></strong></td>
                                            <td><?php echo $bg['count']; ?></td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-muted">No verified donors yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Donors -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Donor Registrations</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Blood Type</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($donor = $recent_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($donor['full_name']); ?></td>
                                        <td><span class="badge bg-danger"><?php echo htmlspecialchars($donor['blood_group']); ?></span></td>
                                        <td>
                                            <?php 
                                            $badge_class = $donor['status'] == 'Verified' ? 'bg-success' : ($donor['status'] == 'Rejected' ? 'bg-danger' : 'bg-warning');
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $donor['status']; ?></span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($donor['registered_at'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

