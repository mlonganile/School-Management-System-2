<?php
session_start();
require_once 'database.php';

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$error = '';
$success = '';

if ($user_id === 0) {
    header('Location: register.php');
    exit();
}

// Get user info
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: register.php');
    exit();
}

$regions = ['Northern', 'Central', 'Southern', 'Eastern', 'Western'];
$districts = [
    'Northern' => ['Kilimanjaro', 'Arusha', 'Tanga'],
    'Central' => ['Dodoma', 'Iringa', 'Mbeya'],
    'Southern' => ['Mbeya', 'Ruvuma', 'Lindi'],
    'Eastern' => ['Dar es Salaam', 'Morogoro', 'Zanzibar'],
    'Western' => ['Tabora', 'Kigoma', 'Singida']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $region = isset($_POST['region']) ? trim($_POST['region']) : '';
    $district = isset($_POST['district']) ? trim($_POST['district']) : '';
    $date_of_birth = isset($_POST['date_of_birth']) ? trim($_POST['date_of_birth']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';

    // Handle passport picture upload
    $passport_picture = '';
    if (isset($_FILES['passport_picture']) && $_FILES['passport_picture']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['passport_picture']['tmp_name'];
        $file_name = basename($_FILES['passport_picture']['name']);
        $upload_dir = 'uploads/passports/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $unique_name = time() . '_' . $user_id . '_' . $file_name;
        if (move_uploaded_file($file_tmp, $upload_dir . $unique_name)) {
            $passport_picture = $upload_dir . $unique_name;
        }
    }

    // Validation
    if (empty($first_name) || empty($last_name) || empty($phone) || empty($region) || empty($district)) {
        $error = 'All fields are required';
    } else {
        // Update user profile
        $update_fields = 'first_name = ?, last_name = ?, phone = ?, region = ?, district = ?, gender = ?, date_of_birth = ?, address = ?';
        $params = [$first_name, $last_name, $phone, $region, $district, $gender, $date_of_birth, $address];
        
        if (!empty($passport_picture)) {
            $update_fields .= ', passport_picture = ?';
            $params[] = $passport_picture;
        }
        
        $update_fields .= ' WHERE id = ?';
        $params[] = $user_id;
        
        $stmt = $pdo->prepare('UPDATE users SET ' . $update_fields);
        
        try {
            $stmt->execute($params);
            $success = 'Profile completed successfully! Redirecting to login...';
            header('Refresh: 2; url=login.php');
        } catch (PDOException $e) {
            $error = 'Profile update failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Profile - School Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box" style="max-width: 600px;">
            <div class="auth-header">
                <h1>Complete Your Profile</h1>
                <p>Please provide your personal information</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="complete_profile.php?user_id=<?php echo $user_id; ?>" class="auth-form" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group" style="flex: 1; margin-right: 10px;">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" required placeholder="Enter first name">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" required placeholder="Enter last name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="Enter phone number">
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth">
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="">-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="region">Region *</label>
                    <select id="region" name="region" required onchange="updateDistricts()">
                        <option value="">-- Select Region --</option>
                        <?php foreach ($regions as $reg): ?>
                            <option value="<?php echo $reg; ?>"><?php echo $reg; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="district">District *</label>
                    <select id="district" name="district" required>
                        <option value="">-- Select District --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter your address" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="passport_picture">Passport Size Photo (Optional)</label>
                    <input type="file" id="passport_picture" name="passport_picture" accept="image/*">
                    <small>Recommended size: 4x6 cm, Max 5MB</small>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Complete Profile</button>
            </form>
        </div>
    </div>

    <script>
    const districtsByRegion = <?php echo json_encode($districts); ?>;

    function updateDistricts() {
        const region = document.getElementById('region').value;
        const districtSelect = document.getElementById('district');
        districtSelect.innerHTML = '<option value="">-- Select District --</option>';
        
        if (region && districtsByRegion[region]) {
            districtsByRegion[region].forEach(district => {
                const option = document.createElement('option');
                option.value = district;
                option.textContent = district;
                districtSelect.appendChild(option);
            });
        }
    }
    </script>
</body>
</html>