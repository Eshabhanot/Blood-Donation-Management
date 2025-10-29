<?php
require_once '../config.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['donor_id'])) {
    $donor_id = $_POST['donor_id'];
    $action = $_POST['action'];
    $admin_id = getCurrentAdminId();
    
    $status = $action == 'verify' ? 'Verified' : ($action == 'reject' ? 'Rejected' : 'Pending');
    
    $stmt = $conn->prepare("UPDATE donors SET status = ?, verified_by = ?, verified_at = NOW() WHERE id = ?");
    $stmt->bind_param("sii", $status, $admin_id, $donor_id);
    $stmt->execute();
    $stmt->close();
}

// Get filter parameters
$filter_status = $_GET['status'] ?? 'all';
$search_query = $_GET['search'] ?? '';
$blood_group_filter = $_GET['blood_group'] ?? 'all';

// Build query
$where_clauses = array("1=1");
$params = array();
$types = "";

if ($filter_status != 'all') {
    $where_clauses[] = "status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

if (!empty($search_query)) {
    $where_clauses[] = "(full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search_query%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

if ($blood_group_filter != 'all') {
    $where_clauses[] = "blood_group = ?";
    $params[] = $blood_group_filter;
    $types .= "s";
}

$query = "SELECT d.*, a.username as verified_by_username 
          FROM donors d 
          LEFT JOIN admins a ON d.verified_by = a.id 
          WHERE " . implode(" AND ", $where_clauses) . " 
          ORDER BY d.registered_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donors - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: #f8f9fa;">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-users-cog"></i> Manage Donors
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all" <?php echo $filter_status == 'all' ? 'selected' : ''; ?>>All</option>
                            <option value="Pending" <?php echo $filter_status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Verified" <?php echo $filter_status == 'Verified' ? 'selected' : ''; ?>>Verified</option>
                            <option value="Rejected" <?php echo $filter_status == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select">
                            <option value="all">All</option>
                            <option value="A+" <?php echo $blood_group_filter == 'A+' ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo $blood_group_filter == 'A-' ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo $blood_group_filter == 'B+' ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo $blood_group_filter == 'B-' ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo $blood_group_filter == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo $blood_group_filter == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                            <option value="O+" <?php echo $blood_group_filter == 'O+' ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo $blood_group_filter == 'O-' ? 'selected' : ''; ?>>O-</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Name, email, or phone" value="<?php echo htmlspecialchars($search_query); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Donors Table -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-table"></i> Donor List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Blood Group</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($donor = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $donor['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($donor['full_name']); ?></strong><br>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> 
                                            DOB: <?php echo date('M d, Y', strtotime($donor['date_of_birth'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($donor['phone']); ?><br>
                                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($donor['email']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger" style="font-size: 1rem;">
                                            <?php echo htmlspecialchars($donor['blood_group']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($donor['city']); ?>, <?php echo htmlspecialchars($donor['state']); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($donor['pincode']); ?></small>
                                    </td>
                                    <td>
                                        <?php 
                                        $badge_class = $donor['status'] == 'Verified' ? 'bg-success' : ($donor['status'] == 'Rejected' ? 'bg-danger' : 'bg-warning');
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <?php echo $donor['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($donor['registered_at'])); ?><br>
                                        <?php if ($donor['verified_by_username']): ?>
                                            <small class="text-muted">Verified by: <?php echo htmlspecialchars($donor['verified_by_username']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($donor['status'] == 'Pending'): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="donor_id" value="<?php echo $donor['id']; ?>">
                                                <button type="submit" name="action" value="verify" class="btn btn-sm btn-success mb-1">
                                                    <i class="fas fa-check"></i> Verify
                                                </button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="donor_id" value="<?php echo $donor['id']; ?>">
                                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to reject this donor?');">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                                <?php echo $donor['status']; ?>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No donors found matching the criteria</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

