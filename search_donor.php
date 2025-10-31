<?php
require_once 'config.php';

$conn = getDBConnection();
$results = array();
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['blood_group'])) {
    $blood_group = $_GET['blood_group'] ?? $_POST['blood_group'] ?? '';
    $city = $_GET['city'] ?? $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    
    if (!empty($blood_group)) {
        $search_performed = true;
        $query = "SELECT * FROM donors WHERE blood_group = ? AND status = 'Verified'";
        $params = array($blood_group);
        $types = "s";
        
        if (!empty($city)) {
            $query .= " AND city LIKE ?";
            $city_param = "%$city%";
            $params[] = $city_param;
            $types .= "s";
        }
        
        if (!empty($state)) {
            $query .= " AND state LIKE ?";
            $state_param = "%$state%";
            $params[] = $state_param;
            $types .= "s";
        }
        
        $query .= " ORDER BY full_name ASC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Blood Donors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-section {
            background: linear-gradient(135deg, #e61313ff 0%, #764ba2 100%);
            color: white;
            padding: 50px 0;
            margin-top: 20px;
        }
        .donor-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid #dc3545;
        }
        .donor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .blood-badge {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body style="background: #f8f9fa;">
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="search_donor.php">Find Donors</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_donor.php">Become a Donor</a></li>
                    <?php if (isAdmin()): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php elseif (isUser()): ?>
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

    <!-- Search Section -->
    <div class="search-section">
        <div class="container">
            <h2 class="text-center mb-4"><i class="fas fa-search"></i> Find Blood Donors</h2>
            <form method="GET" action="search_donor.php">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Blood Group *</label>
                        <select class="form-select" name="blood_group" required>
                            <option value="">Select Blood Group</option>
                            <option value="A+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                            <option value="O+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" placeholder="Enter city" value="<?php echo htmlspecialchars($_GET['city'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">State</label>
                        <input type="text" class="form-control" name="state" placeholder="Enter state" value="<?php echo htmlspecialchars($_GET['state'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="submit" class="btn btn-light btn-lg w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="container my-5">
        <?php if ($search_performed): ?>
            <?php if (count($results) > 0): ?>
                <h3 class="mb-4">Found <?php echo count($results); ?> donor(s)</h3>
                <div class="row">
                    <?php foreach ($results as $donor): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card donor-card h-100">
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="blood-badge bg-danger text-white d-inline-block">
                                        <?php echo htmlspecialchars($donor['blood_group']); ?>
                                    </div>
                                </div>
                                <h5 class="card-title text-center">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($donor['full_name']); ?>
                                </h5>
                                <hr>
                                <p class="mb-2">
                                    <i class="fas fa-phone text-primary"></i> 
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($donor['phone']); ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-envelope text-primary"></i> 
                                    <strong>Email:</strong> <?php echo htmlspecialchars($donor['email']); ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-danger"></i> 
                                    <?php echo htmlspecialchars($donor['city']); ?>, <?php echo htmlspecialchars($donor['state']); ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-birthday-cake text-success"></i> 
                                    <strong>Age:</strong> <?php 
                                        $dob = new DateTime($donor['date_of_birth']);
                                        $now = new DateTime();
                                        $age = $now->diff($dob)->y;
                                        echo $age; 
                                    ?> years
                                </p>
                                <?php if ($donor['last_donation_date']): ?>
                                <p class="mb-0">
                                    <i class="fas fa-calendar text-warning"></i> 
                                    <strong>Last Donation:</strong> <?php echo date('M d, Y', strtotime($donor['last_donation_date'])); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                    <h4>No donors found</h4>
                    <p>Try searching with different criteria or check back later.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

