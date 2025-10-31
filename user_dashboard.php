<?php
require_once 'config.php';
requireUser();

$conn = getDBConnection();
$userId = getCurrentUserId();

$stmt = $conn->prepare('SELECT id, donation_date, amount, method, recipient, status, notes FROM donations WHERE user_id = ? ORDER BY donation_date DESC, id DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$donations = $stmt->get_result();

// Fallback: if no donations, try to infer from donor profile matched by email
$fallbackDonation = null;
if ($donations->num_rows === 0) {
    $u = $conn->prepare('SELECT email, name FROM users WHERE id = ?');
    $u->bind_param('i', $userId);
    $u->execute();
    $ures = $u->get_result();
    if ($userRow = $ures->fetch_assoc()) {
        $d = $conn->prepare("SELECT last_donation_date FROM donors WHERE email = ? AND status = 'Verified' ORDER BY verified_at DESC LIMIT 1");
        $d->bind_param('s', $userRow['email']);
        $d->execute();
        $dres = $d->get_result();
        if ($drow = $dres->fetch_assoc()) {
            if (!empty($drow['last_donation_date'])) {
                $fallbackDonation = [
                    'donation_date' => $drow['last_donation_date'],
                    'amount' => null,
                    'method' => 'Blood Donation',
                    'recipient' => 'Blood Bank',
                    'status' => 'Completed',
                    'notes' => 'Derived from verified donor profile'
                ];
            }
        }
        $d->close();
    }
    $u->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donations - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(230, 19, 19, 0.85), rgba(118, 75, 162, 0.85));
            color: white;
            padding: 48px 0;
        }
        .table thead th {
            white-space: nowrap;
        }
    </style>
    </head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-heart-pulse"></i> Blood Bank</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_donor.php">Find Donors</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_donor.php">Become a Donor</a></li>
                    <?php if (isAdmin()): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php elseif (isUser()): ?>
                    <li class="nav-item"><a class="nav-link active" href="user_dashboard.php">My Donations</a></li>
                    <li class="nav-item"><span class="nav-link">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="user_signup.php">Sign Up</a></li>
                    <li class="nav-item"><a class="nav-link" href="user_login.php">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <h2 class="mb-0"><i class="fas fa-hand-holding-droplet me-2"></i>My Donation History</h2>
            <p class="mb-0">Track all your blood donations in one place.</p>
        </div>
    </div>

    <div class="container my-4">
        <?php if ($donations->num_rows === 0 && $fallbackDonation === null): ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <div>
                    You have no recorded donations yet.
                </div>
            </div>
        <?php else: ?>
            <div class="table-responsive shadow-sm">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Amount (ml)</th>
                            <th>Method</th>
                            <th>Recipient</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $donations->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['donation_date'])); ?></td>
                            <td><?php echo $row['amount'] !== null ? htmlspecialchars($row['amount']) : '-'; ?></td>
                            <td><?php echo $row['method'] ? htmlspecialchars($row['method']) : '-'; ?></td>
                            <td><?php echo $row['recipient'] ? htmlspecialchars($row['recipient']) : '-'; ?></td>
                            <td>
                                <?php if ($row['status'] === 'Completed'): ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php elseif ($row['status'] === 'Pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Cancelled</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-truncate" style="max-width: 240px;" title="<?php echo htmlspecialchars($row['notes'] ?? ''); ?>">
                                <?php echo $row['notes'] ? htmlspecialchars($row['notes']) : '-'; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($fallbackDonation !== null): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($fallbackDonation['donation_date'])); ?></td>
                            <td>-</td>
                            <td><?php echo htmlspecialchars($fallbackDonation['method']); ?></td>
                            <td><?php echo htmlspecialchars($fallbackDonation['recipient']); ?></td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td class="text-truncate" style="max-width: 240px;" title="<?php echo htmlspecialchars($fallbackDonation['notes']); ?>"><?php echo htmlspecialchars($fallbackDonation['notes']); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Home</a>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 Blood Donation Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>


