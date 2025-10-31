<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* .hero-section {
            background: linear-gradient(135deg, #e61313ff 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        } */
            .hero-section {
    position: relative;
    background: url('blood.jpg') center/cover no-repeat;
    color: white;
    padding: 100px 0;
    z-index: 1;
}

/* Add a gradient + opacity overlay */
.hero-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(230, 19, 19, 0.8), rgba(118, 75, 162, 0.8));
    z-index: -1;
}

        .feature-card {
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .btn-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heart-pulse"></i> Blood Bank
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search_donor.php">Find Donors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register_donor.php">Become a Donor</a>
                    </li>
                    <?php if (isAdmin()): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php elseif (isUser()): ?>
                    <li class="nav-item"><a class="nav-link" href="user_dashboard.php">My Donations</a></li>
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

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Save Lives, Donate Blood</h1>
            <p class="lead mb-5">Every donation matters. Be a hero in someone's life story.</p>
            <a href="register_donor.php" class="btn btn-light btn-custom me-3">
                <i class="fas fa-user-plus"></i> Register as Donor
            </a>
            <a href="search_donor.php" class="btn btn-outline-light btn-custom">
                <i class="fas fa-search"></i> Find Donors
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container my-5">
        <h2 class="text-center mb-5">Why Donate Blood?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Save Lives</h5>
                        <p class="card-text">Your blood donation can save up to 3 lives. Be a hero!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Health Benefits</h5>
                        <p class="card-text">Regular donation helps maintain iron levels and reduces cardiovascular risk.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Community Support</h5>
                        <p class="card-text">Join thousands of donors making a difference in the community.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blood Groups Info -->
    <div class="container my-5">
        <h2 class="text-center mb-5">Blood Group Compatibility</h2>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Blood Group</th>
                                <th>Can Donate To</th>
                                <th>Can Receive From</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>A+</td><td>A+, AB+</td><td>A+, A-, O+, O-</td></tr>
                            <tr><td>A-</td><td>A+, A-, AB+, AB-</td><td>A-, O-</td></tr>
                            <tr><td>B+</td><td>B+, AB+</td><td>B+, B-, O+, O-</td></tr>
                            <tr><td>B-</td><td>B+, B-, AB+, AB-</td><td>B-, O-</td></tr>
                            <tr><td>AB+</td><td>AB+</td><td>All blood types</td></tr>
                            <tr><td>AB-</td><td>AB+, AB-</td><td>AB-, A-, B-, O-</td></tr>
                            <tr><td>O+</td><td>O+, A+, B+, AB+</td><td>O+, O-</td></tr>
                            <tr><td>O-</td><td>All blood types</td><td>O-</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 Blood Donation Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

